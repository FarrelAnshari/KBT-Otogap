<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\ServiceCategory;
use App\Models\Workshop;
use Illuminate\Http\Request;

class WorkshopController extends Controller
{
    public function index(Request $request)
    {
        $query = Workshop::active()->with(['city', 'district', 'reviews', 'services']);

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($cityId = $request->input('city')) {
            $query->where('city_id', $cityId);
        }

        if ($categoryId = $request->input('category')) {
            $query->whereHas('services', function ($q) use ($categoryId) {
                $q->where('service_category_id', $categoryId);
            });
        }

        if ($minRating = $request->input('rating')) {
            $query->whereIn('id', function ($q) use ($minRating) {
                $q->select('workshop_id')
                  ->from('reviews')
                  ->groupBy('workshop_id')
                  ->havingRaw('AVG(rating) >= ?', [$minRating]);
            });
        }

        if ($minPrice = $request->input('min_price')) {
            $query->whereHas('services', function ($q) use ($minPrice) {
                $q->where('price', '>=', $minPrice);
            });
        }

        if ($maxPrice = $request->input('max_price')) {
            $query->whereHas('services', function ($q) use ($maxPrice) {
                $q->where('price', '<=', $maxPrice);
            });
        }

        // Sorting
        switch ($request->input('sort', 'rekomendasi')) {
            case 'rating':
                $query->withAvg('reviews', 'rating')->orderByDesc('reviews_avg_rating');
                break;
            case 'harga':
                $query->withMin('services', 'price')->orderBy('services_min_price');
                break;
            case 'terbaru':
                $query->orderByDesc('created_at');
                break;
            default:
                $query->orderByDesc('is_verified')->orderByDesc('created_at');
        }

        $workshops = $query->withCount('reviews')->paginate(8)->withQueryString();

        $cities = City::all();
        $categories = ServiceCategory::all();

        return view('workshops.index', compact('workshops', 'cities', 'categories'));
    }

    public function show($slug)
    {
        $workshop = Workshop::where('slug', $slug)
            ->with(['city', 'district', 'services.serviceCategory', 'reviews.user'])
            ->withCount('reviews')
            ->firstOrFail();

        $isFavorited = false;
        if (auth()->check()) {
            $isFavorited = \App\Models\Favorite::where('user_id', auth()->id())
                ->where('workshop_id', $workshop->id)
                ->exists();
        }

        return view('workshops.show', compact('workshop', 'isFavorited'));
    }
}