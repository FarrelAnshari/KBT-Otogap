<?php

use App\Http\Controllers\AdminAuditLogController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookingMessageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\WorkshopCalendarController;
use App\Http\Controllers\WorkshopController;
use App\Http\Controllers\WorkshopDashboardController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/bengkel', [WorkshopController::class, 'index'])->name('workshops.index');
Route::get('/bengkel/bandingkan', [WorkshopController::class, 'compare'])->name('workshops.compare');
Route::get('/bengkel/{slug}', [WorkshopController::class, 'show'])->name('workshops.show');
Route::get('/layanan', function () {
    $categories = \App\Models\ServiceCategory::withCount('services')->get();
    $estimatorData = [];

    foreach ($categories as $cat) {
        $byType = [];
        foreach (['semua', 'mobil', 'motor'] as $vt) {
            try {
                $q = \App\Models\Service::where('service_category_id', $cat->id);
                if ($vt !== 'semua') {
                    $q->whereIn('vehicle_type', [$vt, 'semua']);
                }
                $min = (int) ($q->min('price') ?? 75000);
                $max = (int) ($q->max('price') ?? max($min, 250000));
            } catch (\Throwable $e) {
                $min = 75000;
                $max = 250000;
            }
            $byType[$vt] = ['min' => $min, 'max' => max($min, $max)];
        }
        $estimatorData[] = [
            'id' => $cat->id,
            'name' => $cat->name,
            'prices' => $byType,
        ];
    }

    return view('layanan', compact('categories', 'estimatorData'));
})->name('layanan');
Route::get('/promo', function () {
    $promos = collect();
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('promos')) {
            $promos = \App\Models\Promo::where('is_active', true)
                ->where(function ($q) {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                })
                ->orderByDesc('created_at')
                ->get()
                ->filter(fn ($p) => $p->isUsableNow())
                ->values();
        }
    } catch (\Throwable $e) {
        $promos = collect();
    }

    if ($promos->isEmpty()) {
        $promos = collect([
            new \App\Models\Promo([
                'code' => 'HEMAT20',
                'title' => 'Diskon 20% Servis Berkala (maks. Rp100.000)',
                'discount_type' => 'percent',
                'discount_value' => 20,
                'max_discount' => 100000,
                'min_subtotal' => 0,
                'first_booking_only' => false,
                'is_active' => true,
            ]),
            new \App\Models\Promo([
                'code' => 'SERVIS10',
                'title' => 'Diskon 10% Semua Layanan (maks. Rp50.000)',
                'discount_type' => 'percent',
                'discount_value' => 10,
                'max_discount' => 50000,
                'min_subtotal' => 0,
                'first_booking_only' => false,
                'is_active' => true,
            ]),
            new \App\Models\Promo([
                'code' => 'OTOGAP50',
                'title' => 'Potongan Rp50.000 Pengguna Baru (min. Rp100.000)',
                'discount_type' => 'fixed',
                'discount_value' => 50000,
                'max_discount' => null,
                'min_subtotal' => 100000,
                'first_booking_only' => true,
                'is_active' => true,
            ]),
        ]);
    }

    return view('promos', compact('promos'));
})->name('promos.index');
Route::get('/tentang', function () {
    $aboutStats = \Illuminate\Support\Facades\Cache::remember('otogap.about_stats', 300, function () {
        $avgRating = \App\Models\Review::avg('rating');
        return [
            'verifiedCount' => \App\Models\Workshop::where('is_verified', true)->count(),
            'customerCount' => \App\Models\User::where('role', 'customer')->count(),
            'ratingDisplay' => $avgRating ? number_format($avgRating, 1) . '/5' : 'Belum ada',
            'cityCount' => \App\Models\City::count(),
        ];
    });

    return view('tentang', $aboutStats);
})->name('tentang');
Route::view('/privasi', 'legal.privacy')->name('legal.privacy');
Route::view('/syarat-ketentuan', 'legal.terms')->name('legal.terms');
Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter.subscribe');
Route::view('/offline', 'offline')->name('offline');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/lacak-booking', [BookingController::class, 'track'])->name('bookings.track');
Route::get('/darurat', [WorkshopController::class, 'emergency'])->name('emergency.index');
Route::get('/kontak', [ContactController::class, 'show'])->name('contact.show');
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return match(auth()->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'bengkel' => redirect()->route('workshop.dashboard'),
            'customer' => redirect()->route('customer.dashboard'),
            default => redirect()->route('home'),
        };
    })->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile/avatar', [ProfileController::class, 'destroyAvatar'])->name('profile.avatar.destroy');

    // Notifications & Local Demo Activity Bot
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/poll', [NotificationController::class, 'poll'])->name('notifications.poll');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.readAll');
    Route::post('/demo-bot/tick', [NotificationController::class, 'triggerBot'])->name('demo.bot.tick');

    // Customer Routes
    Route::middleware('role:customer')->prefix('customer')->name('customer.')->group(function () {
        Route::get('/', [CustomerController::class, 'dashboard'])->name('dashboard');
        Route::get('/bookings', [CustomerController::class, 'bookings'])->name('bookings');
        Route::put('/bookings/{id}/reschedule', [CustomerController::class, 'rescheduleBooking'])->name('bookings.reschedule');
        Route::put('/bookings/{id}/cancel', [CustomerController::class, 'cancelBooking'])->name('bookings.cancel');
        Route::get('/favorites', [CustomerController::class, 'favorites'])->name('favorites');
        Route::post('/favorites', [CustomerController::class, 'toggleFavorite'])->name('favorites.toggle');
        Route::get('/vehicles', [CustomerController::class, 'vehicles'])->name('vehicles');
        Route::post('/vehicles', [CustomerController::class, 'storeVehicle'])->name('vehicles.store');
        Route::get('/vehicles/{id}/edit', [CustomerController::class, 'editVehicle'])->name('vehicles.edit');
        Route::put('/vehicles/{id}', [CustomerController::class, 'updateVehicle'])->name('vehicles.update');
        Route::delete('/vehicles/{id}', [CustomerController::class, 'destroyVehicle'])->name('vehicles.destroy');
        Route::get('/service-history', [CustomerController::class, 'serviceHistory'])->name('service-history');
    });

    // Booking (creation restricted to customers; slots/invoice/calendar checked per role in controller)
    Route::middleware('role:customer')->group(function () {
        Route::get('/booking/create', [BookingController::class, 'create'])->name('bookings.create');
        Route::get('/booking/check-promo', [BookingController::class, 'checkPromo'])->name('bookings.checkPromo');
        Route::post('/booking', [BookingController::class, 'store'])->name('bookings.store');
    });
    Route::get('/booking/slots', [BookingController::class, 'availableSlots'])->name('bookings.slots');
    Route::get('/booking/{id}/invoice', [BookingController::class, 'invoice'])->name('bookings.invoice');
    Route::get('/booking/{id}/calendar', [BookingController::class, 'downloadCalendar'])->name('bookings.calendar');
    Route::post('/booking/{id}/payment-proof', [BookingController::class, 'uploadPaymentProof'])->name('bookings.paymentProof');
    Route::post('/booking/{id}/messages', [BookingMessageController::class, 'store'])->name('bookings.messages.store');

    // Reviews
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::put('/reviews/{id}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{id}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Workshop (Bengkel) Routes
    Route::middleware('role:bengkel')->prefix('workshop')->name('workshop.')->group(function () {
        Route::get('/', [WorkshopDashboardController::class, 'dashboard'])->name('dashboard');
        Route::post('/setup', [WorkshopDashboardController::class, 'storeWorkshop'])->name('setup');
        Route::get('/edit', [WorkshopDashboardController::class, 'editWorkshop'])->name('edit');
        Route::put('/edit', [WorkshopDashboardController::class, 'updateWorkshop'])->name('update');
        Route::delete('/gallery', [WorkshopDashboardController::class, 'destroyGalleryPhoto'])->name('gallery.destroy');
        Route::get('/services', [WorkshopDashboardController::class, 'services'])->name('services');
        Route::post('/services', [WorkshopDashboardController::class, 'storeService'])->name('services.store');
        Route::get('/services/{id}/edit', [WorkshopDashboardController::class, 'editService'])->name('services.edit');
        Route::put('/services/{id}', [WorkshopDashboardController::class, 'updateService'])->name('services.update');
        Route::delete('/services/{id}', [WorkshopDashboardController::class, 'destroyService'])->name('services.destroy');
        Route::get('/bookings', [WorkshopDashboardController::class, 'bookings'])->name('bookings');
        Route::get('/bookings/export', [WorkshopDashboardController::class, 'exportBookings'])->name('bookings.export');
        Route::put('/bookings/{id}/status', [WorkshopDashboardController::class, 'updateBookingStatus'])->name('bookings.status');
        Route::put('/bookings/{id}/payment', [WorkshopDashboardController::class, 'markPaid'])->name('bookings.payment');
        Route::put('/bookings/{id}/inspection', [WorkshopDashboardController::class, 'saveInspection'])->name('bookings.inspection');
        Route::get('/reviews', [WorkshopDashboardController::class, 'reviews'])->name('reviews');
        Route::post('/reviews/{id}/reply', [WorkshopDashboardController::class, 'replyReview'])->name('reviews.reply');
        Route::get('/calendar', [WorkshopCalendarController::class, 'index'])->name('calendar');
    });

    // Admin Routes
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::get('/workshops', [AdminController::class, 'workshops'])->name('workshops');
        Route::put('/workshops/{id}/verify', [AdminController::class, 'verifyWorkshop'])->name('workshops.verify');
        Route::post('/workshops/{id}/sync-photo', [AdminController::class, 'syncGooglePhoto'])->name('workshops.syncPhoto');
        Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
        Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
        Route::put('/categories/{id}', [AdminController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/categories/{id}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');
        Route::get('/cities', [AdminController::class, 'cities'])->name('cities');
        Route::post('/cities', [AdminController::class, 'storeCity'])->name('cities.store');
        Route::delete('/cities/{id}', [AdminController::class, 'destroyCity'])->name('cities.destroy');
        Route::post('/districts', [AdminController::class, 'storeDistrict'])->name('districts.store');
        Route::delete('/districts/{id}', [AdminController::class, 'destroyDistrict'])->name('districts.destroy');
        Route::get('/promos', [AdminController::class, 'promos'])->name('promos');
        Route::post('/promos', [AdminController::class, 'storePromo'])->name('promos.store');
        Route::put('/promos/{id}/toggle', [AdminController::class, 'togglePromo'])->name('promos.toggle');
        Route::delete('/promos/{id}', [AdminController::class, 'destroyPromo'])->name('promos.destroy');
        Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
        Route::get('/bookings/export', [AdminController::class, 'exportBookings'])->name('bookings.export');
        Route::get('/broadcast', [AdminController::class, 'broadcast'])->name('broadcast');
        Route::post('/broadcast', [AdminController::class, 'sendBroadcast'])->name('broadcast.send');
        Route::get('/messages', [AdminController::class, 'messages'])->name('messages');
        Route::put('/messages/{id}/resolve', [AdminController::class, 'resolveMessage'])->name('messages.resolve');
        Route::get('/subscribers/export', [AdminController::class, 'exportSubscribers'])->name('subscribers.export');
        Route::get('/audit-logs', [AdminAuditLogController::class, 'index'])->name('auditLogs');
        Route::get('/audit-logs/export', [AdminAuditLogController::class, 'export'])->name('auditLogs.export');
    });
});