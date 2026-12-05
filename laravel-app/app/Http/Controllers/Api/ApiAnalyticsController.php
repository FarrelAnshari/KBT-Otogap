<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WebsiteVisit;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ApiAnalyticsController extends Controller
{
    public function overview(Request $request)
    {
        $days = $request->get('days', 7);
        
        // Visits over time
        $visitData = [];
        $visitLabels = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $visitLabels[] = $date->format('D, d M');
            $visitData[] = WebsiteVisit::whereDate('visited_at', $date)->count();
        }

        // Top pages
        $topPages = WebsiteVisit::select('page', \Illuminate\Support\Facades\DB::raw('COUNT(*) as count'))
            ->groupBy('page')
            ->orderByDesc('count')
            ->limit(5)
            ->get();

        // User types
        $userTypes = [
            'guest' => WebsiteVisit::whereNull('user_id')->count(),
            'customer' => WebsiteVisit::whereHas('user', function($q) {
                $q->where('role', 'customer');
            })->count(),
            'admin' => WebsiteVisit::whereHas('user', function($q) {
                $q->where('role', 'admin');
            })->count(),
        ];

        // Stats
        $stats = [
            'total_visits' => WebsiteVisit::count(),
            'today_visits' => WebsiteVisit::today()->count(),
            'this_week_visits' => WebsiteVisit::thisWeek()->count(),
            'this_month_visits' => WebsiteVisit::thisMonth()->count(),
        ];

        return response()->json([
            'chart' => [
                'labels' => $visitLabels,
                'data' => $visitData,
            ],
            'top_pages' => $topPages,
            'user_types' => $userTypes,
            'stats' => $stats,
        ]);
    }

    public function recentActivity(Request $request)
    {
        $limit = $request->get('limit', 10);
        
        $activity = WebsiteVisit::with('user')
            ->orderByDesc('visited_at')
            ->limit($limit)
            ->get();

        return response()->json($activity);
    }

    public function stats()
    {
        $stats = [
            'total_workshops' => \App\Models\Workshop::count(),
            'total_customers' => \App\Models\User::where('role', 'customer')->count(),
            'completed_bookings' => \App\Models\Booking::where('status', 'completed')->count(),
            'avg_rating' => \App\Models\Review::avg('rating') ?? 0,
            'total_cities' => \App\Models\Workshop::whereNotNull('city_id')->distinct('city_id')->count('city_id'),
        ];

        return response()->json($stats);
    }
}