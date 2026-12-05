<?php

namespace App\Http\Controllers;

use App\Mail\BookingNotificationMail;
use App\Models\AppNotification;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\PaymentMethod;
use App\Models\Transaction;
use App\Models\Workshop;
use App\Models\Vehicle;
use App\Support\BookingMailer;
use App\Support\CalendarIcs;
use App\Support\PromoCode;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function create(Request $request)
    {
        $workshop = Workshop::with('services.serviceCategory')->findOrFail($request->workshop_id);
        $vehicles = auth()->user()->vehicles;
        $paymentMethods = PaymentMethod::where('is_active', true)->get();

        return view('bookings.create', compact('workshop', 'vehicles', 'paymentMethods'));
    }

    public function availableSlots(Request $request)
    {
        $validated = $request->validate([
            'workshop_id' => 'required|exists:workshops,id',
            'date' => 'required|date|after_or_equal:today',
        ]);

        $workshop = Workshop::findOrFail($validated['workshop_id']);

        return response()->json($this->buildSlotsForDate($workshop, $validated['date']));
    }

    public function checkPromo(Request $request)
    {
        $validated = $request->validate([
            'code' => 'nullable|string|max:32',
            'subtotal' => 'required|integer|min:0',
        ]);

        $result = PromoCode::evaluate($validated['code'] ?? '', (int) $validated['subtotal'], auth()->id());

        return response()->json($result);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'workshop_id' => 'required|exists:workshops,id',
            'vehicle_id' => [
                'required',
                Rule::exists('vehicles', 'id')->where(fn($q) => $q->where('user_id', auth()->id())),
            ],
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required|string',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'promo_code' => 'nullable|string|max:32',
            'services' => 'required|array|min:1',
            'services.*' => 'exists:services,id',
            'notes' => 'nullable|string|max:500',
        ], [
            'workshop_id.required' => 'Bengkel wajib dipilih.',
            'vehicle_id.required' => 'Kendaraan wajib dipilih.',
            'vehicle_id.exists' => 'Kendaraan tidak ditemukan di garasi Anda.',
            'booking_date.required' => 'Tanggal booking wajib diisi.',
            'booking_date.after_or_equal' => 'Tanggal booking tidak boleh di masa lalu.',
            'booking_time.required' => 'Jam booking wajib diisi.',
            'payment_method_id.required' => 'Metode pembayaran wajib dipilih.',
            'services.required' => 'Pilih minimal satu layanan.',
            'services.min' => 'Pilih minimal satu layanan.',
        ]);

        try {
            $workshop = Workshop::findOrFail($request->workshop_id);

            $slotCheck = $this->buildSlotsForDate($workshop, $request->booking_date);
            if ($slotCheck['closed']) {
                return back()->withInput()->with('error', 'Bengkel tutup pada tanggal yang dipilih. Silakan pilih hari lain.');
            }

            $matchedSlot = collect($slotCheck['slots'])->firstWhere('time', $request->booking_time);
            if (!$matchedSlot) {
                return back()->withInput()->with('error', 'Jam booking di luar jam operasional bengkel.');
            }
            if ($matchedSlot['is_full']) {
                return back()->withInput()->with('error', 'Slot jam ' . $request->booking_time . ' sudah penuh. Silakan pilih jam lain.');
            }

            $subtotal = 0;
            $serviceData = [];

            foreach ($request->services as $serviceId) {
                $service = $workshop->services()->where('id', $serviceId)->first();
                if ($service) {
                    $subtotal += $service->price;
                    $serviceData[] = ['service_id' => $serviceId, 'price' => $service->price];
                }
            }

            if (empty($serviceData)) {
                return back()->withInput()->with('error', 'Layanan yang dipilih tidak valid untuk bengkel ini.');
            }

            $promoResult = PromoCode::evaluate($request->input('promo_code'), $subtotal, auth()->id());
            $discountAmount = $promoResult['valid'] ? (int) $promoResult['discount'] : 0;
            $appliedPromoCode = $promoResult['valid'] ? $promoResult['code'] : null;
            $finalTotal = max(0, $subtotal - $discountAmount);

            $booking = DB::transaction(function () use ($request, $workshop, $appliedPromoCode, $discountAmount, $finalTotal, $serviceData) {
                $currentSlotCount = Booking::where('workshop_id', $workshop->id)
                    ->whereDate('booking_date', $request->booking_date)
                    ->where('booking_time', $request->booking_time)
                    ->where('status', '!=', 'cancelled')
                    ->lockForUpdate()
                    ->count();

                if ($currentSlotCount >= $workshop->slotCapacity()) {
                    throw new \RuntimeException('SLOT_FULL');
                }

                $created = Booking::create([
                    'user_id' => auth()->id(),
                    'workshop_id' => $request->workshop_id,
                    'vehicle_id' => $request->vehicle_id,
                    'booking_date' => $request->booking_date,
                    'booking_time' => $request->booking_time,
                    'notes' => $request->notes,
                    'promo_code' => $appliedPromoCode,
                    'discount_amount' => $discountAmount,
                    'status' => 'pending',
                    'total_price' => $finalTotal,
                ]);

                if ($appliedPromoCode) {
                    try {
                        if (\Illuminate\Support\Facades\Schema::hasTable('promos')) {
                            \App\Models\Promo::where('code', $appliedPromoCode)->increment('used_count');
                        }
                    } catch (\Throwable $e) {
                    }
                }

                foreach ($serviceData as $detail) {
                    BookingDetail::create(array_merge($detail, ['booking_id' => $created->id]));
                }

                Transaction::create([
                    'booking_id' => $created->id,
                    'payment_method_id' => $request->payment_method_id,
                    'amount' => $finalTotal,
                    'status' => 'pending',
                ]);

                return $created;
            });

            if ($workshop->user_id) {
                AppNotification::notify(
                    (int) $workshop->user_id,
                    'Booking Baru ' . $booking->booking_code,
                    auth()->user()->name . ' menjadwalkan servis pada ' . $booking->booking_date->format('d M Y') . ' pukul ' . $booking->booking_time . '.',
                    route('workshop.bookings'),
                    'booking'
                );
            }

            foreach (\App\Models\User::where('role', 'admin')->where('is_active', true)->pluck('id') as $adminId) {
                AppNotification::notify(
                    (int) $adminId,
                    'Transaksi Booking Baru ' . $booking->booking_code,
                    auth()->user()->name . ' memesan servis di ' . $workshop->name . ' (Rp' . number_format($booking->total_price, 0, ',', '.') . ').',
                    route('admin.bookings'),
                    'booking'
                );
            }

            BookingMailer::send($booking, BookingNotificationMail::KIND_CREATED);

            return redirect()->route('customer.bookings')
                ->with('success', 'Booking ' . $booking->booking_code . ' berhasil dibuat! Menunggu konfirmasi dari bengkel.');
        } catch (\RuntimeException $e) {
            if ($e->getMessage() === 'SLOT_FULL') {
                return back()->withInput()->with('error', 'Slot jam ' . $request->booking_time . ' baru saja penuh. Silakan pilih jam lain.');
            }
            return back()->withInput()->with('error', 'Gagal membuat booking. Silakan coba lagi.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal membuat booking. Silakan coba lagi.');
        }
    }

    public function invoice($id)
    {
        $booking = Booking::with([
            'user',
            'workshop.city',
            'workshop.district',
            'vehicle',
            'bookingDetails.service',
            'transaction.paymentMethod',
        ])->findOrFail($id);

        $user = auth()->user();
        $isOwner = $booking->user_id === $user->id;
        $isWorkshopOwner = $booking->workshop && $booking->workshop->user_id === $user->id;
        $isAdmin = $user->role === 'admin';

        if (!$isOwner && !$isWorkshopOwner && !$isAdmin) {
            abort(403, 'Anda tidak memiliki akses ke invoice ini.');
        }

        return view('bookings.invoice', compact('booking'));
    }

    public function downloadCalendar($id)
    {
        $booking = Booking::with(['workshop.city', 'vehicle', 'bookingDetails.service'])->findOrFail($id);

        $user = auth()->user();
        $isOwner = $booking->user_id === $user->id;
        $isWorkshopOwner = $booking->workshop && $booking->workshop->user_id === $user->id;
        $isAdmin = $user->role === 'admin';

        if (!$isOwner && !$isWorkshopOwner && !$isAdmin) {
            abort(403, 'Anda tidak memiliki akses ke jadwal booking ini.');
        }

        $timeParts = explode(':', (string) ($booking->booking_time ?: '09:00'));
        $hour = (int) ($timeParts[0] ?? 9);
        $minute = (int) ($timeParts[1] ?? 0);
        $start = Carbon::parse($booking->booking_date->format('Y-m-d'), 'Asia/Jakarta')->setTime($hour, $minute);

        $code = $booking->booking_code ?: ('OTG-' . str_pad((string) $booking->id, 5, '0', STR_PAD_LEFT));
        $services = $booking->bookingDetails->pluck('service.name')->filter()->implode(', ') ?: 'Servis Kendaraan';
        $vehicleText = $booking->vehicle
            ? ($booking->vehicle->brand . ' ' . $booking->vehicle->type . ' (' . $booking->vehicle->license_plate . ')')
            : 'Kendaraan';
        $location = trim(($booking->workshop->name ?? 'Bengkel OtoGap') . ' - ' . ($booking->workshop->address ?? ''));

        $ics = CalendarIcs::buildEvent(
            $code . '@otogap.com',
            'Servis OtoGap: ' . ($booking->workshop->name ?? 'Bengkel') . ' (' . $code . ')',
            "Kode: {$code}\nKendaraan: {$vehicleText}\nLayanan: {$services}\nEstimasi: Rp" . number_format($booking->total_price, 0, ',', '.'),
            $location,
            $start,
            60
        );

        return response($ics, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="otogap-booking-' . $code . '.ics"',
        ]);
    }

    public function track(Request $request)
    {
        $code = strtoupper(trim((string) $request->query('code', '')));
        $email = strtolower(trim((string) $request->query('email', '')));
        $searched = ($code !== '' || $email !== '');
        $booking = null;

        if ($code !== '' && $email !== '') {
            $throttleKey = 'track-booking:' . $request->ip();
            if (RateLimiter::tooManyAttempts($throttleKey, 15)) {
                $seconds = RateLimiter::availableIn($throttleKey);
                return redirect()->route('bookings.track')
                    ->with('error', "Terlalu banyak percobaan pelacakan. Coba lagi dalam {$seconds} detik.");
            }
            RateLimiter::hit($throttleKey, 60);

            $booking = Booking::whereRaw('UPPER(booking_code) = ?', [$code])
                ->whereHas('user', fn ($q) => $q->whereRaw('LOWER(email) = ?', [$email]))
                ->with(['workshop.city', 'vehicle', 'bookingDetails.service', 'transaction.paymentMethod'])
                ->first();
        }

        return view('bookings.track', compact('booking', 'searched', 'code', 'email'));
    }

    public function uploadPaymentProof(Request $request, $id)
    {
        $booking = Booking::where('id', $id)
            ->where('user_id', auth()->id())
            ->with(['transaction', 'workshop'])
            ->firstOrFail();

        if ($booking->status === 'cancelled') {
            return back()->with('error', 'Booking yang dibatalkan tidak dapat diunggah bukti pembayarannya.');
        }

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png,webp|max:3072',
        ], [
            'payment_proof.required' => 'Pilih file gambar bukti pembayaran terlebih dahulu.',
            'payment_proof.image' => 'Bukti pembayaran harus berupa gambar (JPG, PNG, atau WebP).',
            'payment_proof.max' => 'Ukuran file maksimal 3 MB.',
        ]);

        $tx = $booking->transaction;
        if (!$tx) {
            $tx = Transaction::create([
                'booking_id' => $booking->id,
                'payment_method_id' => PaymentMethod::first()?->id,
                'amount' => $booking->total_price,
                'status' => 'pending',
            ]);
        }

        if ($tx->payment_proof && Storage::disk('public')->exists($tx->payment_proof)) {
            Storage::disk('public')->delete($tx->payment_proof);
        }

        $path = $request->file('payment_proof')->store('payment-proofs', 'public');
        $tx->update([
            'payment_proof' => $path,
            'proof_uploaded_at' => now(),
        ]);

        if ($booking->workshop?->user_id) {
            AppNotification::notify(
                (int) $booking->workshop->user_id,
                'Bukti Pembayaran Diunggah ' . $booking->booking_code,
                auth()->user()->name . ' mengunggah bukti pembayaran untuk booking ' . $booking->booking_code . '.',
                route('workshop.bookings'),
                'payment'
            );
        }

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi bengkel.');
    }

    private function buildSlotsForDate(Workshop $workshop, string $date): array
    {
        $parsedDate = Carbon::parse($date);

        if ($workshop->isClosedOnDate($parsedDate->toDateString())) {
            return ['closed' => true, 'hours' => 'Libur Khusus', 'slots' => []];
        }

        $hoursStr = '08:00 - 17:00';

        if (is_array($workshop->opening_hours) && !empty($workshop->opening_hours)) {
            $dayAliases = [
                0 => ['sunday', 'minggu'],
                1 => ['monday', 'senin'],
                2 => ['tuesday', 'selasa'],
                3 => ['wednesday', 'rabu'],
                4 => ['thursday', 'kamis'],
                5 => ['friday', 'jumat'],
                6 => ['saturday', 'sabtu'],
            ];
            $normalized = [];
            foreach ($workshop->opening_hours as $k => $v) {
                $normalized[strtolower(trim((string) $k))] = trim((string) $v);
            }
            foreach ($dayAliases[$parsedDate->dayOfWeek] ?? [] as $alias) {
                if (!empty($normalized[$alias])) {
                    $hoursStr = $normalized[$alias];
                    break;
                }
            }
        }

        if (strcasecmp($hoursStr, 'Tutup') === 0) {
            return ['closed' => true, 'hours' => 'Tutup', 'slots' => []];
        }

        $openHour = 8;
        $closeHour = 17;
        $parts = array_map('trim', explode('-', $hoursStr));
        if (count($parts) === 2) {
            try {
                $openHour = (int) Carbon::parse($parts[0])->format('G');
                $closeHour = (int) Carbon::parse($parts[1])->format('G');
            } catch (\Exception $e) {
                $openHour = 8;
                $closeHour = 17;
            }
        }

        if ($closeHour <= $openHour) {
            return ['closed' => true, 'hours' => $hoursStr, 'slots' => []];
        }

        $capacity = $workshop->slotCapacity();
        $bookedCounts = Booking::where('workshop_id', $workshop->id)
            ->whereDate('booking_date', $parsedDate->toDateString())
            ->where('status', '!=', 'cancelled')
            ->selectRaw('booking_time, COUNT(*) as total')
            ->groupBy('booking_time')
            ->pluck('total', 'booking_time');

        $isToday = $parsedDate->isToday();
        $currentHour = (int) now()->format('G');

        $slots = [];
        for ($h = $openHour; $h < $closeHour; $h++) {
            $time = sprintf('%02d:00', $h);
            $count = (int) ($bookedCounts[$time] ?? 0);
            $isFull = $count >= $capacity;
            $isPast = $isToday && $h <= $currentHour;

            $slots[] = [
                'time' => $time,
                'booked_count' => $count,
                'capacity' => $capacity,
                'is_full' => $isFull,
                'is_past' => $isPast,
                'available' => !$isFull && !$isPast,
            ];
        }

        return ['closed' => false, 'hours' => $hoursStr, 'slots' => $slots];
    }
}