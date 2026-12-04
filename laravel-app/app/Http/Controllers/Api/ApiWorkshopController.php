<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Workshop;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;

class ApiWorkshopController extends Controller
{
    public function index(Request $request)
    {
        $query = Workshop::with(['services', 'city']);

        if ($request->has('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->has('lokasi')) {
            $query->whereHas('city', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->lokasi . '%');
            });
        }

        if ($request->has('layanan')) {
            $query->whereHas('services', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->layanan . '%');
            });
        }

        if ($request->has('rating_min')) {
            $query->where('rating', '>=', $request->rating_min);
        }

        if ($request->has('min_price')) {
            $query->where('harga_min', '>=', $request->min_price);
        }

        if ($request->has('max_price')) {
            $query->where('harga_max', '<=', $request->max_price);
        }

        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'rating':
                    $query->orderByDesc('rating');
                    break;
                case 'harga':
                    $query->orderBy('harga_min');
                    break;
                default:
                    $query->orderByDesc('rating');
            }
        } else {
            $query->orderByDesc('rating');
        }

        $workshops = $query->get()->map(function ($workshop) {
            return [
                'id' => $workshop->id,
                'nama' => $workshop->nama,
                'slug' => $workshop->slug,
                'kategori' => $workshop->kategori,
                'rating' => $workshop->rating,
                'ulasan' => $workshop->ulasan_count ?? 0,
                'lokasi' => $workshop->city ? $workshop->city->nama . ' · ' . $workshop->jarak . ' km' : $workshop->alamat,
                'harga' => $workshop->harga_min,
                'verified' => $workshop->verified,
                'deskripsi' => $workshop->deskripsi,
                'img' => $workshop->gambar ? asset('storage/' . $workshop->gambar) : 'https://via.placeholder.com/600x400?text=No+Image',
            ];
        });

        return response()->json($workshops);
    }

    public function show($slug)
    {
        $workshop = Workshop::where('slug', $slug)
            ->with(['services', 'city', 'reviews.user'])
            ->firstOrFail();

        return response()->json([
            'id' => $workshop->id,
            'nama' => $workshop->nama,
            'slug' => $workshop->slug,
            'kategori' => $workshop->kategori,
            'rating' => $workshop->rating,
            'ulasan' => $workshop->reviews->count(),
            'lokasi' => $workshop->city ? $workshop->city->nama . ' · ' . $workshop->jarak . ' km' : $workshop->alamat,
            'harga' => $workshop->harga_min,
            'verified' => $workshop->verified,
            'deskripsi' => $workshop->deskripsi,
            'img' => $workshop->gambar ? asset('storage/' . $workshop->gambar) : 'https://via.placeholder.com/600x400?text=No+Image',
            'services' => $workshop->services,
            'reviews' => $workshop->reviews,
        ]);
    }

    public function categories()
    {
        $categories = ServiceCategory::withCount('services')->get()->map(function ($category) {
            return [
                'id' => $category->id,
                'nama' => $category->nama,
                'icon' => $this->getCategoryIcon($category->nama),
                'services_count' => $category->services_count,
            ];
        });

        return response()->json($categories);
    }

    private function getCategoryIcon($nama)
    {
        $icons = [
            'Servis Mobil' => '🚗',
            'Servis Motor' => '🏍️',
            'Ganti Ban' => '🛞',
            'Body Repair' => '🎨',
            'Aki & Listrik' => '🔋',
            'Spare Part' => '🧰',
        ];

        return $icons[$nama] ?? '🔧';
    }
}