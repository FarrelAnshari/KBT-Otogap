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

        $lat = $request->filled('lat') && is_numeric($request->input('lat')) ? (float) $request->input('lat') : null;
        $lng = $request->filled('lng') && is_numeric($request->input('lng')) ? (float) $request->input('lng') : null;
        $hasUserLocation = $lat !== null && $lng !== null && $lat >= -90 && $lat <= 90 && $lng >= -180 && $lng <= 180;

        if ($hasUserLocation) {
            $query->withDistance($lat, $lng);
        }

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhereHas('city', fn($cq) => $cq->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('district', fn($dq) => $dq->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('services', fn($sq) => $sq->where('name', 'like', "%{$search}%"));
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

        $vehicleType = $request->input('vehicle_type');
        if (in_array($vehicleType, ['mobil', 'motor'], true)) {
            $query->whereHas('services', function ($q) use ($vehicleType) {
                $q->whereIn('vehicle_type', [$vehicleType, 'semua']);
            });
        }

        if ($minRating = $request->input('rating')) {
            $query->whereIn('id', function ($q) use ($minRating) {
                $q->select('workshop_id')
                  ->from('reviews')
                  ->groupBy('workshop_id')
                  ->havingRaw('AVG(rating) >= ?', [(float) $minRating]);
            });
        }

        if ($minPrice = $request->input('min_price')) {
            $query->whereHas('services', function ($q) use ($minPrice) {
                $q->where('price', '>=', (int) $minPrice);
            });
        }

        if ($maxPrice = $request->input('max_price')) {
            $query->whereHas('services', function ($q) use ($maxPrice) {
                $q->where('price', '<=', (int) $maxPrice);
            });
        }

        // Radius filter in km when user location is provided
        if ($hasUserLocation && $request->filled('radius') && is_numeric($request->input('radius'))) {
            $radiusKm = max(1, min(200, (float) $request->input('radius')));
            $haversine = Workshop::haversineSql();
            $query->whereNotNull('latitude')
                  ->whereNotNull('longitude')
                  ->whereRaw("{$haversine} <= ?", [$lat, $lng, $lat, $radiusKm]);
        }

        // Map viewport bounding-box filter ("Cari di area peta ini")
        if (
            $request->filled('sw_lat') && $request->filled('sw_lng') &&
            $request->filled('ne_lat') && $request->filled('ne_lng') &&
            is_numeric($request->input('sw_lat')) && is_numeric($request->input('sw_lng')) &&
            is_numeric($request->input('ne_lat')) && is_numeric($request->input('ne_lng'))
        ) {
            $swLat = (float) $request->input('sw_lat');
            $swLng = (float) $request->input('sw_lng');
            $neLat = (float) $request->input('ne_lat');
            $neLng = (float) $request->input('ne_lng');

            $query->whereNotNull('latitude')
                  ->whereNotNull('longitude')
                  ->whereBetween('latitude', [min($swLat, $neLat), max($swLat, $neLat)])
                  ->whereBetween('longitude', [min($swLng, $neLng), max($swLng, $neLng)]);
        }

        // Open now filter
        if ($request->boolean('open_now')) {
            $openIds = (clone $query)->get(['workshops.id', 'workshops.opening_hours'])
                ->filter(fn(Workshop $w) => $w->isOpenNow())
                ->pluck('id');
            $query->whereIn('workshops.id', $openIds);
        }

        // Sorting
        $defaultSort = $hasUserLocation ? 'terdekat' : 'rekomendasi';
        $sort = $request->input('sort', $defaultSort);

        switch ($sort) {
            case 'terdekat':
                if ($hasUserLocation) {
                    $haversine = Workshop::haversineSql();
                    $query->orderByRaw('CASE WHEN latitude IS NULL OR longitude IS NULL THEN 1 ELSE 0 END ASC')
                          ->orderByRaw("COALESCE({$haversine}, 999999) ASC", [$lat, $lng, $lat]);
                } else {
                    $query->orderByDesc('is_verified')->orderByDesc('created_at');
                }
                break;
            case 'rating':
                $query->withAvg('reviews', 'rating')->orderByDesc('reviews_avg_rating');
                break;
            case 'harga':
                $query->withMin('services', 'price')->orderByRaw('CASE WHEN services_min_price IS NULL THEN 1 ELSE 0 END ASC')->orderBy('services_min_price');
                break;
            case 'terbaru':
                $query->orderByDesc('created_at');
                break;
            default:
                $query->orderByDesc('is_verified')->orderByDesc('created_at');
        }

        $mapWorkshops = (clone $query)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->withMin('services', 'price')
            ->take(100)
            ->get()
            ->map(function (Workshop $w) use ($hasUserLocation) {
                return [
                    'id' => $w->id,
                    'name' => $w->name,
                    'slug' => $w->slug,
                    'address' => $w->address,
                    'location' => $w->location,
                    'lat' => (float) $w->latitude,
                    'lng' => (float) $w->longitude,
                    'rating' => $w->avg_rating,
                    'reviews_count' => $w->reviews_count,
                    'min_price' => $w->min_price,
                    'is_verified' => (bool) $w->is_verified,
                    'is_open' => $w->isOpenNow(),
                    'today_hours' => $w->today_hours,
                    'distance_km' => ($hasUserLocation && $w->distance_km !== null) ? round((float) $w->distance_km, 1) : null,
                    'image_url' => $w->image_url,
                    'url' => route('workshops.show', $w->slug),
                    'booking_url' => auth()->check()
                        ? route('bookings.create', ['workshop_id' => $w->id])
                        : route('login'),
                ];
            })
            ->values();

        $workshops = $query->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->withMin('services', 'price')
            ->paginate(8)
            ->withQueryString();

        $cities = City::all();
        $categories = ServiceCategory::all();

        return view('workshops.index', compact(
            'workshops',
            'cities',
            'categories',
            'mapWorkshops',
            'hasUserLocation',
            'lat',
            'lng',
            'sort'
        ));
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

    public function compare(Request $request)
    {
        $rawIds = $request->input('ids', '');
        $ids = is_array($rawIds)
            ? $rawIds
            : explode(',', (string) $rawIds);

        $ids = collect($ids)
            ->map(fn ($id) => (int) trim((string) $id))
            ->filter(fn ($id) => $id > 0)
            ->unique()
            ->take(3)
            ->values();

        $workshops = collect();
        if ($ids->isNotEmpty()) {
            $loaded = Workshop::whereIn('id', $ids)
                ->with(['city', 'district', 'services.serviceCategory'])
                ->withCount('reviews')
                ->get()
                ->keyBy('id');

            $workshops = $ids->map(fn ($id) => $loaded->get($id))->filter()->values();
        }

        return view('workshops.compare', compact('workshops'));
    }

    public function emergency(Request $request)
    {
        $issue = $request->query('issue', 'mogok');
        $lat = $request->query('lat');
        $lng = $request->query('lng');
        $hasLocation = is_numeric($lat) && is_numeric($lng);

        $query = Workshop::active()
            ->with(['city', 'district'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        if ($hasLocation) {
            $query->withDistance((float) $lat, (float) $lng, null)
                ->orderBy('distance_km');
        } else {
            $query->orderByDesc('is_verified')->orderByDesc('created_at');
        }

        $workshops = $query->take(10)->get()
            ->sortByDesc(fn ($w) => $w->isOpenNow() ? 1 : 0)
            ->take(5)
            ->values();

        return view('emergency', compact('workshops', 'issue', 'lat', 'lng', 'hasLocation'));
    }
}