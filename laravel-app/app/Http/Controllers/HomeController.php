<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Review;
use App\Models\ServiceCategory;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = ServiceCategory::withCount('services')->get();
        $workshops = Workshop::active()
            ->with(['city', 'district'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->withMin('services', 'price')
            ->orderByDesc('is_verified')
            ->take(6)
            ->get();

        // Real statistics
        $stats = [
            'total_workshops' => Workshop::active()->count(),
            'total_customers' => User::where('role', 'customer')->count(),
            'completed_bookings' => Booking::where('status', 'completed')->count(),
            'avg_rating' => Review::avg('rating') ?? 0,
        ];

        return view('home', compact('categories', 'workshops', 'stats'));
    }
}
