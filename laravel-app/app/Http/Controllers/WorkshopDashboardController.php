<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\PaymentMethod;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\ServiceHistory;
use App\Models\Transaction;
use App\Models\Workshop;
use App\Support\BookingMailer;
use App\Support\CsvSanitizer;
use App\Support\GalleryManager;
use App\Support\InspectionReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WorkshopDashboardController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $workshop = $user->workshops()->first();

        if (!$workshop) {
            return view('dashboard.workshop-setup');
        }

        $bookings = Booking::where('workshop_id', $workshop->id)
            ->with('user')
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        $stats = [
            'total_bookings' => Booking::where('workshop_id', $workshop->id)->count(),
            'pending' => Booking::where('workshop_id', $workshop->id)->where('status', 'pending')->count(),
            'completed' => Booking::where('workshop_id', $workshop->id)->where('status', 'completed')->count(),
            'total_services' => Service::where('workshop_id', $workshop->id)->count(),
            'paid_revenue' => (int) Transaction::where('status', 'paid')
                ->whereHas('booking', fn ($q) => $q->where('workshop_id', $workshop->id))
                ->sum('amount'),
        ];

        $revenueLabels = [];
        $revenueData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->startOfMonth()->subMonths($i);
            $revenueLabels[] = $month->format('M Y');
            $revenueData[] = (int) Transaction::where('status', 'paid')
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->whereHas('booking', fn ($q) => $q->where('workshop_id', $workshop->id))
                ->sum('amount');
        }

        $bookingData = [];
        $bookingLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $bookingLabels[] = $date->format('d M');
            $bookingData[] = Booking::where('workshop_id', $workshop->id)->whereDate('booking_date', $date)->count();
        }

        $rawStatus = Booking::where('workshop_id', $workshop->id)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusData = [
            'pending' => (int) ($rawStatus['pending'] ?? 0),
            'confirmed' => (int) ($rawStatus['confirmed'] ?? 0),
            'on_process' => (int) ($rawStatus['on_process'] ?? 0),
            'completed' => (int) ($rawStatus['completed'] ?? 0),
            'cancelled' => (int) ($rawStatus['cancelled'] ?? 0),
        ];

        $todayBookings = Booking::where('workshop_id', $workshop->id)->whereDate('booking_date', today())->count();
        $newCustomers = Booking::where('workshop_id', $workshop->id)->whereDate('created_at', today())->distinct('user_id')->count('user_id');
        $latestReview = Review::where('workshop_id', $workshop->id)->latest()->first();

        $topServices = BookingDetail::whereHas('booking', fn ($q) => $q->where('workshop_id', $workshop->id))
            ->with('service')
            ->selectRaw('service_id, count(*) as total')
            ->groupBy('service_id')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        return view('dashboard.workshop', compact(
            'workshop',
            'bookings',
            'stats',
            'revenueLabels',
            'revenueData',
            'bookingLabels',
            'bookingData',
            'statusData',
            'todayBookings',
            'newCustomers',
            'latestReview',
            'topServices'
        ));
    }

    public function storeWorkshop(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string',
            'city_id' => 'required|exists:cities,id',
            'phone' => 'nullable|string|max:20',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'gallery' => 'nullable|array|max:3',
            'gallery.*' => 'image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        try {
            $imagePath = $request->hasFile('image')
                ? $request->file('image')->store('workshops', 'public')
                : null;

            $galleryPaths = [];
            if ($request->hasFile('gallery')) {
                foreach ($request->file('gallery') as $file) {
                    $galleryPaths[] = $file->store('workshops/gallery', 'public');
                }
            }

            $workshop = Workshop::create([
                'user_id' => auth()->id(),
                'name' => $request->name,
                'slug' => Str::slug($request->name) . '-' . Str::random(5),
                'description' => $request->description,
                'address' => $request->address,
                'city_id' => $request->city_id,
                'phone' => $request->phone,
                'latitude' => $request->filled('latitude') ? $request->latitude : null,
                'longitude' => $request->filled('longitude') ? $request->longitude : null,
                'image' => $imagePath,
                'gallery' => !empty($galleryPaths) ? $galleryPaths : null,
            ]);

            return redirect()->route('workshop.dashboard')->with('success', 'Bengkel berhasil dibuat!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal membuat bengkel.');
        }
    }

    public function editWorkshop()
    {
        $workshop = auth()->user()->workshops()->firstOrFail();
        return view('dashboard.workshop-edit', compact('workshop'));
    }

    public function updateWorkshop(Request $request)
    {
        $workshop = auth()->user()->workshops()->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string',
            'phone' => 'nullable|string|max:20',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'image_url' => 'nullable|url|max:500',
            'max_bookings_per_slot' => 'nullable|integer|min:1|max:10',
            'closed_dates_text' => 'nullable|string|max:1000',
            'gallery' => 'nullable|array|max:3',
            'gallery.*' => 'image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        try {
            $data = $request->only(['name', 'description', 'address', 'phone']);
            $data['latitude'] = $request->filled('latitude') ? $request->latitude : null;
            $data['longitude'] = $request->filled('longitude') ? $request->longitude : null;

            if ($request->hasFile('image')) {
                if ($workshop->image && !str_starts_with((string) $workshop->image, 'http') && Storage::disk('public')->exists($workshop->image)) {
                    Storage::disk('public')->delete($workshop->image);
                }
                $data['image'] = $request->file('image')->store('workshops', 'public');
            } elseif ($request->filled('image_url')) {
                $data['image'] = trim($request->input('image_url'));
            }

            if ($request->hasFile('gallery')) {
                $existingGallery = GalleryManager::normalize(is_array($workshop->gallery) ? $workshop->gallery : []);
                $remainingSlots = GalleryManager::remainingSlots($existingGallery);

                if ($remainingSlots <= 0) {
                    return back()->withInput()->with('error', 'Galeri sudah penuh (maks. 3 foto). Hapus foto lama terlebih dahulu sebelum menambah foto baru.');
                }

                $galleryPaths = [];
                foreach (array_slice($request->file('gallery'), 0, $remainingSlots) as $file) {
                    $galleryPaths[] = $file->store('workshops/gallery', 'public');
                }
                $data['gallery'] = GalleryManager::merge($existingGallery, $galleryPaths);
            }
            
            // Handle opening_hours
            if ($request->has('opening_hours')) {
                $openingHours = $request->input('opening_hours', []);
                // Clean up empty values
                $data['opening_hours'] = array_filter($openingHours, function($value) {
                    return !empty(trim($value));
                });
            }

            if ($request->filled('max_bookings_per_slot')) {
                $data['max_bookings_per_slot'] = max(1, min(10, (int) $request->input('max_bookings_per_slot')));
            }

            if ($request->has('closed_dates_text')) {
                $rawDates = preg_split('/[\s,]+/', (string) $request->input('closed_dates_text'), -1, PREG_SPLIT_NO_EMPTY);
                $validDates = collect($rawDates)
                    ->map(fn ($d) => trim((string) $d))
                    ->filter(fn ($d) => preg_match('/^\d{4}-\d{2}-\d{2}$/', $d))
                    ->unique()
                    ->values()
                    ->all();
                $data['closed_dates'] = $validDates;
            }
            
            $workshop->update($data);
            return redirect()->route('workshop.dashboard')->with('success', 'Bengkel berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal memperbarui bengkel.');
        }
    }

    public function destroyGalleryPhoto(Request $request)
    {
        $request->validate([
            'index' => 'required|integer|min:0|max:10',
        ]);

        $workshop = auth()->user()->workshops()->firstOrFail();
        $result = GalleryManager::removeAt(is_array($workshop->gallery) ? $workshop->gallery : [], (int) $request->input('index'));

        if ($result['removed'] === null) {
            return back()->with('error', 'Foto galeri tidak ditemukan.');
        }

        if (!str_starts_with($result['removed'], 'http') && Storage::disk('public')->exists($result['removed'])) {
            Storage::disk('public')->delete($result['removed']);
        }

        $workshop->update(['gallery' => $result['gallery']]);

        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }

    public function services()
    {
        $workshop = auth()->user()->workshops()->firstOrFail();
        $services = Service::where('workshop_id', $workshop->id)
            ->with('serviceCategory')
            ->get();
        $categories = ServiceCategory::all();

        return view('dashboard.workshop-services', compact('workshop', 'services', 'categories'));
    }

    public function storeService(Request $request)
    {
        $workshop = auth()->user()->workshops()->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'service_category_id' => 'required|exists:service_categories,id',
            'description' => 'nullable|string',
            'price' => 'required|integer|min:0',
            'vehicle_type' => 'required|in:mobil,motor,semua',
        ]);

        try {
            Service::create([
                'workshop_id' => $workshop->id,
                'service_category_id' => $request->service_category_id,
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price,
                'vehicle_type' => $request->vehicle_type,
            ]);

            return redirect()->route('workshop.services')->with('success', 'Layanan berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal menambahkan layanan.');
        }
    }

    public function editService($id)
    {
        $workshop = auth()->user()->workshops()->firstOrFail();
        $editingService = Service::where('id', $id)->where('workshop_id', $workshop->id)->firstOrFail();
        $services = Service::where('workshop_id', $workshop->id)
            ->with('serviceCategory')
            ->get();
        $categories = ServiceCategory::all();

        return view('dashboard.workshop-services', compact('workshop', 'services', 'categories', 'editingService'));
    }

    public function updateService(Request $request, $id)
    {
        $workshop = auth()->user()->workshops()->firstOrFail();
        $service = Service::where('id', $id)->where('workshop_id', $workshop->id)->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'service_category_id' => 'required|exists:service_categories,id',
            'description' => 'nullable|string',
            'price' => 'required|integer|min:0',
            'vehicle_type' => 'required|in:mobil,motor,semua',
        ]);

        try {
            $service->update([
                'service_category_id' => $request->service_category_id,
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price,
                'vehicle_type' => $request->vehicle_type,
            ]);

            return redirect()->route('workshop.services')->with('success', 'Layanan berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal memperbarui layanan.');
        }
    }

    public function destroyService($id)
    {
        $workshop = auth()->user()->workshops()->firstOrFail();
        $service = Service::where('id', $id)->where('workshop_id', $workshop->id)->firstOrFail();
        $service->delete();

        return redirect()->route('workshop.services')->with('success', 'Layanan berhasil dihapus.');
    }

    public function bookings(Request $request)
    {
        $workshop = auth()->user()->workshops()->firstOrFail();
        $query = Booking::where('workshop_id', $workshop->id)
            ->with('user', 'vehicle', 'bookingDetails.service', 'transaction.paymentMethod', 'serviceHistory');

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->input('status')) {
            if (in_array($status, ['pending', 'confirmed', 'on_process', 'completed', 'cancelled'], true)) {
                $query->where('status', $status);
            }
        }

        $bookings = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        return view('dashboard.workshop-bookings', compact('workshop', 'bookings'));
    }

    public function exportBookings()
    {
        $workshop = auth()->user()->workshops()->firstOrFail();
        $rows = Booking::where('workshop_id', $workshop->id)
            ->with('user', 'bookingDetails.service', 'transaction.paymentMethod')
            ->orderByDesc('created_at')
            ->get();

        $filename = 'booking-bengkel-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'Kode Booking',
                'Pelanggan',
                'Telepon',
                'Tanggal',
                'Jam',
                'Layanan',
                'Metode Bayar',
                'Status Bayar',
                'Status Booking',
                'Total (Rp)',
            ]);

            foreach ($rows as $b) {
                $tx = $b->transaction;
                fputcsv($out, [
                    CsvSanitizer::cell($b->booking_code ?: ('#' . $b->id)),
                    CsvSanitizer::cell($b->user->name ?? '-'),
                    CsvSanitizer::cell($b->user->phone ?? '-'),
                    CsvSanitizer::cell($b->booking_date?->format('Y-m-d') ?? '-'),
                    CsvSanitizer::cell($b->booking_time ?? '-'),
                    CsvSanitizer::cell($b->bookingDetails->pluck('service.name')->filter()->implode('; ') ?: '-'),
                    CsvSanitizer::cell($tx?->paymentMethod?->name ?? 'Cash'),
                    ($tx && $tx->status === 'paid') ? 'Lunas' : 'Belum Bayar',
                    CsvSanitizer::cell($b->status_label),
                    (int) $b->total_price,
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function markPaid($id)
    {
        $workshop = auth()->user()->workshops()->firstOrFail();
        $booking = Booking::where('id', $id)->where('workshop_id', $workshop->id)->with('transaction')->firstOrFail();

        if ($booking->status === 'cancelled') {
            return back()->with('error', 'Booking yang dibatalkan tidak dapat ditandai lunas.');
        }

        if ($booking->transaction) {
            $booking->transaction->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);
        } else {
            Transaction::create([
                'booking_id' => $booking->id,
                'payment_method_id' => PaymentMethod::first()?->id,
                'amount' => $booking->total_price,
                'status' => 'paid',
                'paid_at' => now(),
            ]);
        }

        AppNotification::notify(
            (int) $booking->user_id,
            'Pembayaran Lunas ' . $booking->booking_code,
            'Pembayaran booking ' . $booking->booking_code . ' di ' . $workshop->name . ' telah dikonfirmasi Lunas.',
            route('bookings.invoice', $booking->id),
            'payment'
        );

        return back()->with('success', 'Pembayaran booking berhasil ditandai Lunas.');
    }

    public function updateBookingStatus(Request $request, $id)
    {
        $workshop = auth()->user()->workshops()->firstOrFail();
        $booking = Booking::where('id', $id)->where('workshop_id', $workshop->id)->firstOrFail();

        $request->validate([
            'status' => 'required|in:confirmed,on_process,completed,cancelled',
        ]);

        try {
            $booking->update(['status' => $request->status]);

            if ($request->status === 'completed') {
                $booking->loadMissing('bookingDetails.service');
                $serviceName = $booking->bookingDetails->pluck('service.name')->filter()->implode(', ') ?: 'Servis Berkala';

                ServiceHistory::firstOrCreate(
                    ['booking_id' => $booking->id],
                    [
                        'user_id' => $booking->user_id,
                        'workshop_id' => $booking->workshop_id,
                        'vehicle_id' => $booking->vehicle_id,
                        'service_name' => $serviceName,
                        'description' => $booking->notes,
                        'cost' => $booking->total_price,
                        'service_date' => $booking->booking_date,
                        'next_service_date' => $booking->booking_date->copy()->addMonths(3),
                    ]
                );
            }

            $statusLabels = [
                'confirmed' => 'Dikonfirmasi',
                'on_process' => 'Sedang Dikerjakan',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
            ];
            $statusLabel = $statusLabels[$request->status] ?? $request->status;

            AppNotification::notify(
                (int) $booking->user_id,
                'Status Booking ' . $booking->booking_code . ': ' . $statusLabel,
                $workshop->name . ' memperbarui status booking Anda menjadi ' . $statusLabel . '.',
                route('customer.bookings'),
                'status'
            );

            BookingMailer::send($booking);

            return redirect()->route('workshop.bookings')->with('success', 'Status booking berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memperbarui status booking.');
        }
    }

    public function reviews()
    {
        $workshop = auth()->user()->workshops()->firstOrFail();
        $reviews = Review::where('workshop_id', $workshop->id)
            ->with(['user', 'booking'])
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('dashboard.workshop-reviews', compact('workshop', 'reviews'));
    }

    public function replyReview(Request $request, $id)
    {
        $workshop = auth()->user()->workshops()->firstOrFail();
        $review = Review::where('id', $id)->where('workshop_id', $workshop->id)->firstOrFail();

        $request->validate([
            'workshop_reply' => 'required|string|max:800',
        ]);

        $review->update([
            'workshop_reply' => trim($request->workshop_reply),
            'replied_at' => now(),
        ]);

        AppNotification::notify(
            (int) $review->user_id,
            'Balasan Ulasan dari ' . $workshop->name,
            $workshop->name . ' membalas ulasan Anda: "' . \Illuminate\Support\Str::limit($review->workshop_reply, 80) . '"',
            route('workshops.show', $workshop->slug),
            'info'
        );

        return back()->with('success', 'Balasan ulasan berhasil disimpan.');
    }

    public function saveInspection(Request $request, $id)
    {
        $workshop = auth()->user()->workshops()->firstOrFail();
        $booking = Booking::where('id', $id)
            ->where('workshop_id', $workshop->id)
            ->with('bookingDetails.service')
            ->firstOrFail();

        if (!in_array($booking->status, ['on_process', 'completed'], true)) {
            return back()->with('error', 'Inspeksi hanya dapat diisi saat kendaraan sedang dikerjakan atau selesai.');
        }

        $validated = $request->validate([
            'odometer_km' => 'nullable|integer|min:0|max:2000000',
            'inspection' => 'nullable|array',
            'mechanic_notes' => 'nullable|string|max:1000',
        ]);

        $report = InspectionReport::normalize($validated['inspection'] ?? []);
        $serviceName = $booking->bookingDetails->pluck('service.name')->filter()->implode(', ') ?: 'Servis Berkala';

        ServiceHistory::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'user_id' => $booking->user_id,
                'workshop_id' => $booking->workshop_id,
                'vehicle_id' => $booking->vehicle_id,
                'service_name' => $serviceName,
                'description' => $booking->notes,
                'cost' => $booking->total_price,
                'odometer_km' => $validated['odometer_km'] !== null ? (int) $validated['odometer_km'] : null,
                'inspection_report' => $report,
                'mechanic_notes' => $validated['mechanic_notes'] ?? null,
                'service_date' => $booking->booking_date,
                'next_service_date' => $booking->booking_date->copy()->addMonths(3),
            ]
        );

        AppNotification::notify(
            (int) $booking->user_id,
            'Laporan Inspeksi Servis ' . $booking->booking_code,
            $workshop->name . ' telah mencatat hasil pemeriksaan 5 titik dan odometer kendaraan Anda.',
            route('customer.service-history'),
            'status'
        );

        return back()->with('success', 'Laporan inspeksi dan odometer berhasil disimpan ke Buku Servis pelanggan.');
    }
}