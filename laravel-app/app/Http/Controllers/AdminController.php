<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\AdminAuditLog;
use App\Models\AppNotification;
use App\Models\Booking;
use App\Models\City;
use App\Models\ContactMessage;
use App\Models\District;
use App\Models\Favorite;
use App\Models\NewsletterSubscriber;
use App\Models\Promo;
use App\Models\Review;
use App\Models\ServiceCategory;
use App\Models\Transaction;
use App\Models\Vehicle;
use App\Models\WebsiteVisit;
use App\Models\Workshop;
use App\Support\CsvSanitizer;
use Illuminate\Http\Request;
use App\Models\User;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Analytics Stats
        $stats = [
            'total_visits' => WebsiteVisit::count(),
            'total_users' => User::count(),
            'total_workshops' => Workshop::count(),
            'total_bookings' => Booking::count(),
            'total_vehicles' => Vehicle::count(),
            'total_favorites' => Favorite::count(),
            'paid_revenue' => (int) Transaction::where('status', 'paid')->sum('amount'),
        ];

        // Website visits last 7 days
        $visitData = [];
        $visitLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $visitLabels[] = $date->format('D, d M');
            $visitData[] = WebsiteVisit::whereDate('visited_at', $date)->count();
        }

        // Most visited pages
        $topPages = WebsiteVisit::select('page', \Illuminate\Support\Facades\DB::raw('COUNT(*) as count'))
            ->groupBy('page')
            ->orderByDesc('count')
            ->limit(5)
            ->get();

        // User type distribution
        $userTypes = [
            'guest' => WebsiteVisit::whereNull('user_id')->count(),
            'customer' => WebsiteVisit::whereHas('user', function($q) {
                $q->where('role', 'customer');
            })->count(),
            'admin' => WebsiteVisit::whereHas('user', function($q) {
                $q->where('role', 'admin');
            })->count(),
        ];

        // Recent activity (last 10 visits)
        $recentActivity = WebsiteVisit::with('user')
            ->orderByDesc('visited_at')
            ->limit(10)
            ->get();

        $revenueLabels = [];
        $revenueData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->startOfMonth()->subMonths($i);
            $revenueLabels[] = $month->format('M Y');
            $revenueData[] = (int) Transaction::where('status', 'paid')
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('amount');
        }

        $rawStatus = Booking::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $bookingStatusCounts = [
            'pending' => (int) ($rawStatus['pending'] ?? 0),
            'confirmed' => (int) ($rawStatus['confirmed'] ?? 0),
            'on_process' => (int) ($rawStatus['on_process'] ?? 0),
            'completed' => (int) ($rawStatus['completed'] ?? 0),
            'cancelled' => (int) ($rawStatus['cancelled'] ?? 0),
        ];

        return view('dashboard.admin', compact(
            'stats',
            'visitData',
            'visitLabels',
            'topPages',
            'userTypes',
            'recentActivity',
            'revenueLabels',
            'revenueData',
            'bookingStatusCounts'
        ));
    }

    public function users(Request $request)
    {
        $query = User::query();

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($role = $request->input('role')) {
            if (in_array($role, ['admin', 'bengkel', 'customer'], true)) {
                $query->where('role', $role);
            }
        }

        $users = $query->orderByDesc('created_at')->paginate(15)->withQueryString();
        return view('dashboard.admin-users', compact('users'));
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $request->validate([
            'role' => 'required|in:admin,bengkel,customer',
            'is_active' => 'required|boolean',
        ]);

        if ((int) $user->id === (int) auth()->id()) {
            if ($request->input('role') !== 'admin' || !$request->boolean('is_active')) {
                return back()->with('error', 'Anda tidak dapat menurunkan peran atau menonaktifkan akun admin Anda sendiri.');
            }
        }

        $user->update($request->only(['role', 'is_active']));
        AdminAuditLog::record(
            'user.update',
            "Mengubah akun {$user->email} (role={$user->role}, active=" . ($user->is_active ? '1' : '0') . ')',
            'User',
            $user->id
        );
        return redirect()->route('admin.users')->with('success', 'User berhasil diperbarui.');
    }

    public function workshops(Request $request)
    {
        $query = Workshop::with('user', 'city');

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhereHas('city', fn ($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('verified') && in_array($request->input('verified'), ['0', '1'], true)) {
            $query->where('is_verified', $request->input('verified') === '1');
        }

        $workshops = $query->orderByDesc('created_at')->paginate(15)->withQueryString();
        return view('dashboard.admin-workshops', compact('workshops'));
    }

    public function verifyWorkshop($id)
    {
        $workshop = Workshop::findOrFail($id);
        $workshop->update(['is_verified' => !$workshop->is_verified]);
        AdminAuditLog::record(
            'workshop.verify',
            ($workshop->is_verified ? 'Memverifikasi' : 'Mencabut verifikasi') . " bengkel {$workshop->name}",
            'Workshop',
            $workshop->id
        );
        return back()->with('success', $workshop->is_verified ? 'Bengkel diverifikasi.' : 'Verifikasi dicabut.');
    }

    public function syncGooglePhoto($id, \App\Services\GooglePlacesPhotoService $photoService)
    {
        $workshop = Workshop::with('city')->findOrFail($id);
        $res = $photoService->syncForWorkshop($workshop, true);

        return back()->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function categories()
    {
        $categories = ServiceCategory::withCount('services')->orderBy('name')->get();
        return view('dashboard.admin-categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:service_categories,name',
            'icon' => 'nullable|string|max:40',
            'description' => 'nullable|string|max:500',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori sudah terdaftar.',
        ]);

        $category = ServiceCategory::create([
            'name' => trim($validated['name']),
            'icon' => isset($validated['icon']) ? trim((string) $validated['icon']) : null,
            'description' => isset($validated['description']) ? trim((string) $validated['description']) : null,
        ]);

        AdminAuditLog::record('category.create', "Menambahkan kategori {$category->name}", 'ServiceCategory', $category->id);

        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, $id)
    {
        $category = ServiceCategory::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:service_categories,name,' . $category->id,
            'icon' => 'nullable|string|max:40',
            'description' => 'nullable|string|max:500',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori sudah digunakan kategori lain.',
        ]);

        $category->update([
            'name' => trim($validated['name']),
            'icon' => isset($validated['icon']) ? trim((string) $validated['icon']) : $category->icon,
            'description' => isset($validated['description']) ? trim((string) $validated['description']) : null,
        ]);

        AdminAuditLog::record('category.update', "Memperbarui kategori {$category->name}", 'ServiceCategory', $category->id);

        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroyCategory($id)
    {
        $category = ServiceCategory::findOrFail($id);

        if ($category->services()->exists()) {
            return redirect()->route('admin.categories')->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh layanan bengkel.');
        }

        $categoryName = $category->name;
        $categoryId = $category->id;
        $category->delete();
        AdminAuditLog::record('category.delete', "Menghapus kategori {$categoryName}", 'ServiceCategory', $categoryId);

        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil dihapus.');
    }

    public function cities()
    {
        $cities = City::with(['districts' => fn ($q) => $q->orderBy('name')])
            ->withCount('workshops')
            ->orderBy('name')
            ->get();
        return view('dashboard.admin-cities', compact('cities'));
    }

    public function storeCity(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        City::create($request->only(['name']));
        return redirect()->route('admin.cities')->with('success', 'Kota berhasil ditambahkan.');
    }

    public function destroyCity($id)
    {
        $city = City::findOrFail($id);
        if ($city->workshops()->exists()) {
            return redirect()->route('admin.cities')->with('error', 'Kota tidak dapat dihapus karena masih memiliki bengkel terdaftar.');
        }

        $cityName = $city->name;
        $cityId = $city->id;
        $city->delete();
        AdminAuditLog::record('city.delete', "Menghapus kota {$cityName}", 'City', $cityId);
        return redirect()->route('admin.cities')->with('success', 'Kota berhasil dihapus.');
    }

    public function storeDistrict(Request $request)
    {
        $request->validate([
            'city_id' => 'required|exists:cities,id',
            'name' => 'required|string|max:120',
        ]);

        District::create([
            'city_id' => (int) $request->city_id,
            'name' => trim($request->name),
        ]);

        return redirect()->route('admin.cities')->with('success', 'Kecamatan berhasil ditambahkan.');
    }

    public function destroyDistrict($id)
    {
        District::findOrFail($id)->delete();
        return redirect()->route('admin.cities')->with('success', 'Kecamatan berhasil dihapus.');
    }

    public function bookings(Request $request)
    {
        $query = Booking::with('user', 'workshop');

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('workshop', fn ($wq) => $wq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->input('status')) {
            if (in_array($status, ['pending', 'confirmed', 'on_process', 'completed', 'cancelled'], true)) {
                $query->where('status', $status);
            }
        }

        $bookings = $query->orderByDesc('created_at')->paginate(20)->withQueryString();
        return view('dashboard.admin-bookings', compact('bookings'));
    }

    public function exportBookings()
    {
        $rows = Booking::with(['user', 'workshop', 'transaction.paymentMethod'])
            ->orderByDesc('created_at')
            ->get();

        $filename = 'laporan-booking-otogap-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'Kode Booking',
                'Pelanggan',
                'Bengkel',
                'Tanggal',
                'Jam',
                'Metode Bayar',
                'Status Bayar',
                'Status Booking',
                'Diskon (Rp)',
                'Total (Rp)',
            ]);

            foreach ($rows as $b) {
                $tx = $b->transaction;
                fputcsv($out, [
                    CsvSanitizer::cell($b->booking_code ?: ('#' . $b->id)),
                    CsvSanitizer::cell($b->user->name ?? '-'),
                    CsvSanitizer::cell($b->workshop->name ?? '-'),
                    CsvSanitizer::cell($b->booking_date?->format('Y-m-d') ?? '-'),
                    CsvSanitizer::cell($b->booking_time ?? '-'),
                    CsvSanitizer::cell($tx?->paymentMethod?->name ?? 'Cash'),
                    ($tx && $tx->status === 'paid') ? 'Lunas' : 'Belum Bayar',
                    CsvSanitizer::cell($b->status_label),
                    (int) ($b->discount_amount ?? 0),
                    (int) $b->total_price,
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function promos()
    {
        $promos = Promo::orderByDesc('created_at')->get();
        return view('dashboard.admin-promos', compact('promos'));
    }

    public function storePromo(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:40|unique:promos,code',
            'title' => 'required|string|max:120',
            'discount_type' => 'required|in:percent,fixed',
            'discount_value' => [
                'required',
                'integer',
                'min:1',
                fn (string $attribute, mixed $value, \Closure $fail) => ($request->input('discount_type') === 'percent' && (int) $value > 100)
                    ? $fail('Diskon persentase maksimal 100%.')
                    : null,
            ],
            'max_discount' => 'nullable|integer|min:1',
            'min_subtotal' => 'nullable|integer|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date',
        ]);

        $createdPromo = Promo::create([
            'code' => strtoupper(trim($request->code)),
            'title' => trim($request->title),
            'discount_type' => $request->discount_type,
            'discount_value' => (int) $request->discount_value,
            'max_discount' => $request->max_discount ? (int) $request->max_discount : null,
            'min_subtotal' => (int) ($request->min_subtotal ?? 0),
            'first_booking_only' => $request->boolean('first_booking_only'),
            'usage_limit' => $request->usage_limit ? (int) $request->usage_limit : null,
            'is_active' => true,
            'expires_at' => $request->expires_at ?: null,
        ]);

        AdminAuditLog::record('promo.create', "Membuat kode promo {$createdPromo->code}", 'Promo', $createdPromo->id);

        return redirect()->route('admin.promos')->with('success', 'Kode promo berhasil dibuat.');
    }

    public function togglePromo($id)
    {
        $promo = Promo::findOrFail($id);
        $promo->update(['is_active' => !$promo->is_active]);

        return redirect()->route('admin.promos')->with('success', 'Status promo ' . $promo->code . ' diperbarui.');
    }

    public function destroyPromo($id)
    {
        $promo = Promo::findOrFail($id);
        $promoCode = $promo->code;
        $promoId = $promo->id;
        $promo->delete();
        AdminAuditLog::record('promo.delete', "Menghapus kode promo {$promoCode}", 'Promo', $promoId);
        return redirect()->route('admin.promos')->with('success', 'Kode promo berhasil dihapus.');
    }

    public function messages()
    {
        $messages = ContactMessage::orderBy('is_resolved')->orderByDesc('created_at')->paginate(12);
        $subscribers = NewsletterSubscriber::orderByDesc('created_at')->get();

        return view('dashboard.admin-messages', compact('messages', 'subscribers'));
    }

    public function resolveMessage($id)
    {
        $msg = ContactMessage::findOrFail($id);
        $msg->update(['is_resolved' => !$msg->is_resolved]);

        return redirect()->route('admin.messages')->with('success', 'Status pesan berhasil diperbarui.');
    }

    public function exportSubscribers()
    {
        $rows = NewsletterSubscriber::orderByDesc('created_at')->get();
        $filename = 'newsletter-subscribers-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Email', 'Tanggal Berlangganan']);
            foreach ($rows as $sub) {
                fputcsv($out, [
                    CsvSanitizer::cell($sub->email),
                    ($sub->subscribed_at ?? $sub->created_at)?->format('Y-m-d H:i:s') ?? '-',
                ]);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function broadcast()
    {
        $logs = AdminAuditLog::with('admin')->orderByDesc('created_at')->paginate(15);
        return view('dashboard.admin-broadcast', compact('logs'));
    }

    public function sendBroadcast(Request $request)
    {
        $validated = $request->validate([
            'audience' => 'required|in:all,customer,bengkel',
            'title' => 'required|string|max:160',
            'message' => 'required|string|max:600',
            'link' => 'nullable|string|max:255',
        ]);

        $query = User::where('is_active', true);
        if ($validated['audience'] === 'all') {
            $query->whereIn('role', ['customer', 'bengkel']);
        } else {
            $query->where('role', $validated['audience']);
        }

        $link = $validated['link'] ? trim($validated['link']) : null;
        $sentCount = 0;

        foreach ($query->pluck('id') as $userId) {
            if (AppNotification::notify((int) $userId, trim($validated['title']), trim($validated['message']), $link, 'info')) {
                $sentCount++;
            }
        }

        AdminAuditLog::record(
            'broadcast.send',
            "Mengirim pengumuman '{$validated['title']}' ke {$sentCount} akun ({$validated['audience']})"
        );

        return redirect()->route('admin.broadcast')
            ->with('success', "Pengumuman berhasil dikirim ke {$sentCount} pengguna.");
    }
}