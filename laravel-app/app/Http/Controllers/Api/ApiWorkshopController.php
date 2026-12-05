<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ServiceCategory;
use App\Models\Workshop;
use Illuminate\Http\Request;

class ApiWorkshopController extends Controller
{
    public function index(Request $request)
    {
        $query = Workshop::active()
            ->with(['services.serviceCategory', 'city', 'district'])
            ->withCount('reviews');

        if ($category = $request->input('category', $request->input('kategori'))) {
            $query->whereHas('services.serviceCategory', function ($q) use ($category) {
                $q->where('name', 'like', '%' . $category . '%');
            });
        }

        if ($location = $request->input('city', $request->input('lokasi'))) {
            $query->whereHas('city', function ($q) use ($location) {
                $q->where('name', 'like', '%' . $location . '%');
            });
        }

        if ($service = $request->input('service', $request->input('layanan'))) {
            $query->whereHas('services', function ($q) use ($service) {
                $q->where('name', 'like', '%' . $service . '%');
            });
        }

        if ($vehicleType = $request->input('vehicle_type')) {
            if (in_array($vehicleType, ['mobil', 'motor'], true)) {
                $query->whereHas('services', function ($q) use ($vehicleType) {
                    $q->whereIn('vehicle_type', [$vehicleType, 'semua']);
                });
            }
        }

        if ($request->filled('min_price')) {
            $minPrice = (int) $request->input('min_price');
            $query->whereHas('services', fn ($q) => $q->where('price', '>=', $minPrice));
        }

        if ($request->filled('max_price')) {
            $maxPrice = (int) $request->input('max_price');
            $query->whereHas('services', fn ($q) => $q->where('price', '<=', $maxPrice));
        }

        $hasLocation = $request->filled('lat') && $request->filled('lng')
            && is_numeric($request->lat) && is_numeric($request->lng);

        if ($hasLocation) {
            $lat = (float) $request->lat;
            $lng = (float) $request->lng;
            $radius = $request->filled('radius') ? (float) $request->radius : null;
            $query->withDistance($lat, $lng, $radius);
        }

        $workshops = $query->get();

        if ($request->filled('rating_min')) {
            $minRating = (float) $request->input('rating_min');
            $workshops = $workshops->filter(fn ($w) => $w->avg_rating >= $minRating);
        }

        $sort = $request->input('sort');
        if ($sort === 'nearest' && $hasLocation) {
            $workshops = $workshops->sortBy('distance_km');
        } elseif ($sort === 'price' || $sort === 'harga') {
            $workshops = $workshops->sortBy(fn ($w) => $w->min_price ?? PHP_INT_MAX);
        } else {
            $workshops = $workshops->sortByDesc('avg_rating');
        }

        $mapped = $workshops->values()->map(function (Workshop $workshop) use ($hasLocation) {
            return [
                'id' => $workshop->id,
                'name' => $workshop->name,
                'slug' => $workshop->slug,
                'rating' => round((float) $workshop->avg_rating, 1),
                'reviews_count' => (int) ($workshop->reviews_count ?? 0),
                'location' => $workshop->location ?: $workshop->address,
                'city' => $workshop->city?->name,
                'district' => $workshop->district?->name,
                'distance_km' => ($hasLocation && $workshop->distance_km !== null)
                    ? round((float) $workshop->distance_km, 1)
                    : null,
                'min_price' => $workshop->min_price,
                'is_verified' => (bool) $workshop->is_verified,
                'is_open_now' => $workshop->isOpenNow(),
                'latitude' => $workshop->latitude,
                'longitude' => $workshop->longitude,
                'description' => $workshop->description,
                'image_url' => $workshop->image_url,
            ];
        });

        return response()->json($mapped);
    }

    public function show($slug)
    {
        $workshop = Workshop::active()
            ->where('slug', $slug)
            ->with(['services.serviceCategory', 'city', 'district', 'reviews.user'])
            ->withCount('reviews')
            ->firstOrFail();

        return response()->json([
            'id' => $workshop->id,
            'name' => $workshop->name,
            'slug' => $workshop->slug,
            'rating' => round((float) $workshop->avg_rating, 1),
            'reviews_count' => (int) ($workshop->reviews_count ?? 0),
            'location' => $workshop->location ?: $workshop->address,
            'address' => $workshop->address,
            'city' => $workshop->city?->name,
            'district' => $workshop->district?->name,
            'min_price' => $workshop->min_price,
            'is_verified' => (bool) $workshop->is_verified,
            'is_open_now' => $workshop->isOpenNow(),
            'open_hours' => $workshop->open_hours,
            'latitude' => $workshop->latitude,
            'longitude' => $workshop->longitude,
            'description' => $workshop->description,
            'image_url' => $workshop->image_url,
            'gallery_urls' => $workshop->gallery_urls,
            'services' => $workshop->services,
            'reviews' => $workshop->reviews,
        ]);
    }

    public function categories()
    {
        $categories = ServiceCategory::withCount('services')->get()->map(function ($category) {
            return [
                'id' => $category->id,
                'name' => $category->name,
                'description' => $category->description,
                'icon' => $category->icon,
                'services_count' => (int) $category->services_count,
            ];
        });

        return response()->json($categories);
    }
}
