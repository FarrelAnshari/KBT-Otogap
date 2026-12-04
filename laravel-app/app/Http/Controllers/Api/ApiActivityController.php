<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ApiActivityController extends Controller
{
    public function index(Request $request)
    {
        $days = $request->get('days', 7);
        
        $data = [];
        $labels = [];
        
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $labels[] = $date->format('D, d M');
            
            $dayActivity = Activity::whereDate('visited_at', $date);
            
            $data[] = [
                'date' => $date->format('Y-m-d'),
                'visits' => $dayActivity->count(),
                'unique_visitors' => $dayActivity->distinct('session_id')->count('session_id'),
            ];
        }

        $stats = [
            'total_visits' => Activity::count(),
            'unique_visitors' => Activity::distinct('session_id')->count('session_id'),
            'today_visits' => Activity::today()->count(),
            'this_week_visits' => Activity::thisWeek()->count(),
            'this_month_visits' => Activity::thisMonth()->count(),
        ];

        return response()->json([
            'chart' => [
                'labels' => $labels,
                'data' => array_column($data, 'visits'),
            ],
            'stats' => $stats,
            'daily' => $data,
        ]);
    }
}