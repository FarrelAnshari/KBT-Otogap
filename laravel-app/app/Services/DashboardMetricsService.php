<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Favorite;
use App\Models\Review;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\WebsiteVisit;
use App\Models\Workshop;

class DashboardMetricsService
{
    public static function formatRupiah(int $amount): string
    {
        return 'Rp' . number_format($amount, 0, ',', '.');
    }

    public static function detectBrowser(?string $userAgent): string
    {
        $ua = (string) $userAgent;
        if ($ua === '') {
            return 'Other';
        }
        if (str_contains($ua, 'OPR') || str_contains($ua, 'Opera')) {
            return 'Opera';
        }
        if (str_contains($ua, 'Edg') || str_contains($ua, 'Edge')) {
            return 'Edge';
        }
        if (str_contains($ua, 'Chrome')) {
            return 'Chrome';
        }
        if (str_contains($ua, 'Firefox')) {
            return 'Firefox';
        }
        if (str_contains($ua, 'Safari')) {
            return 'Safari';
        }

        return 'Other';
    }

    public static function statusStepIndex(string $status): int
    {
        return match ($status) {
            'pending' => 0,
            'confirmed' => 1,
            'on_process' => 2,
            'completed' => 3,
            default => 0,
        };
    }

    /**
     * Build live dashboard metrics tailored to the authenticated user's role.
     *
     * @return array<string, mixed>
     */
    public function forUser(User $user): array
    {
        return match ($user->role) {
            'admin' => $this->forAdmin(),
            'bengkel' => $this->forWorkshop($user),
            default => $this->forCustomer($user),
        };
    }

    /**
     * @return array<string, mixed>
     */
    private function forAdmin(): array
    {
        $paidRevenue = (int) Transaction::where('status', 'paid')->sum('amount');
        $totalBookings = Booking::count();
        $totalUsers = User::count();
        $totalWorkshops = Workshop::count();
        $totalVisits = WebsiteVisit::count();
        $totalVehicles = Vehicle::count();
        $totalFavorites = Favorite::count();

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

        $recentActivity = WebsiteVisit::with('user')
            ->orderByDesc('visited_at')
            ->limit(10)
            ->get()
            ->map(function (WebsiteVisit $activity) {
                return [
                    'visited_at' => $activity->visited_at ? $activity->visited_at->format('d M Y H:i') : '-',
                    'user_name' => $activity->user?->name ?? 'Guest',
                    'user_role' => $activity->user ? ucfirst((string) $activity->user->role) : null,
                    'page' => (string) $activity->page,
                    'ip_address' => (string) ($activity->ip_address ?? '-'),
                    'browser' => self::detectBrowser($activity->user_agent),
                ];
            })
            ->values()
            ->all();

        return [
            'role' => 'admin',
            'updated_at' => now()->format('H:i:s'),
            'stats' => [
                'paid_revenue' => $paidRevenue,
                'paid_revenue_formatted' => self::formatRupiah($paidRevenue),
                'total_bookings' => number_format($totalBookings),
                'total_users' => number_format($totalUsers),
                'total_workshops' => number_format($totalWorkshops),
                'total_visits' => number_format($totalVisits),
                'total_vehicles' => number_format($totalVehicles),
                'total_favorites' => number_format($totalFavorites),
            ],
            'booking_status_counts' => $bookingStatusCounts,
            'recent_activity' => $recentActivity,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function forWorkshop(User $user): array
    {
        $workshop = $user->workshops()->first();

        if (!$workshop) {
            return [
                'role' => 'bengkel',
                'has_workshop' => false,
                'updated_at' => now()->format('H:i:s'),
            ];
        }

        $paidRevenue = (int) Transaction::where('status', 'paid')
            ->whereHas('booking', fn ($q) => $q->where('workshop_id', $workshop->id))
            ->sum('amount');

        $totalBookings = Booking::where('workshop_id', $workshop->id)->count();
        $pending = Booking::where('workshop_id', $workshop->id)->where('status', 'pending')->count();
        $completed = Booking::where('workshop_id', $workshop->id)->where('status', 'completed')->count();
        $totalServices = Service::where('workshop_id', $workshop->id)->count();
        $todayBookings = Booking::where('workshop_id', $workshop->id)->whereDate('booking_date', today())->count();
        $newCustomers = Booking::where('workshop_id', $workshop->id)
            ->whereDate('created_at', today())
            ->distinct('user_id')
            ->count('user_id');
        $latestReview = Review::where('workshop_id', $workshop->id)->latest()->first();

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

        $recentBookings = Booking::where('workshop_id', $workshop->id)
            ->with('user')
            ->orderByDesc('created_at')
            ->take(5)
            ->get()
            ->map(fn (Booking $b) => [
                'id' => $b->id,
                'customer_name' => $b->user?->name ?? '-',
                'booking_date' => $b->booking_date ? $b->booking_date->format('d M Y') : '-',
                'booking_time' => (string) $b->booking_time,
                'status_color' => (string) $b->status_color,
                'status_label' => (string) $b->status_label,
            ])
            ->values()
            ->all();

        return [
            'role' => 'bengkel',
            'has_workshop' => true,
            'updated_at' => now()->format('H:i:s'),
            'stats' => [
                'paid_revenue' => $paidRevenue,
                'paid_revenue_formatted' => self::formatRupiah($paidRevenue),
                'total_bookings' => (string) $totalBookings,
                'pending' => (string) $pending,
                'completed' => (string) $completed,
                'total_services' => (string) $totalServices,
                'today_bookings' => (string) $todayBookings,
                'new_customers' => (string) $newCustomers,
                'latest_review' => $latestReview ? ($latestReview->rating . '/5') : '-',
            ],
            'status_data' => $statusData,
            'recent_bookings' => $recentBookings,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function forCustomer(User $user): array
    {
        $activeBookings = Booking::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'confirmed', 'on_process'])
            ->with('workshop')
            ->orderByDesc('created_at')
            ->get();

        $recentBookings = Booking::where('user_id', $user->id)
            ->with('workshop')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        $totalBookings = Booking::where('user_id', $user->id)->count();
        $favoriteCount = Favorite::where('user_id', $user->id)->count();

        $mapBooking = fn (Booking $b) => [
            'id' => $b->id,
            'workshop_name' => $b->workshop?->name ?? '-',
            'booking_code' => $b->booking_code,
            'booking_date' => $b->booking_date ? $b->booking_date->format('d M Y') : '-',
            'booking_time' => (string) $b->booking_time,
            'total_price_formatted' => self::formatRupiah((int) $b->total_price),
            'status' => (string) $b->status,
            'status_step' => self::statusStepIndex((string) $b->status),
            'status_color' => (string) $b->status_color,
            'status_label' => (string) $b->status_label,
            'invoice_url' => route('bookings.invoice', $b->id),
        ];

        return [
            'role' => 'customer',
            'updated_at' => now()->format('H:i:s'),
            'stats' => [
                'active_bookings' => (string) $activeBookings->count(),
                'total_bookings' => (string) $totalBookings,
                'favorite_count' => (string) $favoriteCount,
            ],
            'active_bookings' => $activeBookings->map($mapBooking)->values()->all(),
            'recent_bookings' => $recentBookings->map($mapBooking)->values()->all(),
        ];
    }
}
