<?php

namespace App\Services;

use App\Models\Workshop;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GooglePlacesPhotoService
{
    /**
     * Fetch official photos for a workshop via Google Places API (New) and store them locally.
     *
     * @return array{ok: bool, count: int, message: string}
     */
    public function syncForWorkshop(Workshop $workshop, bool $force = false): array
    {
        $apiKey = (string) config('services.google_places.api_key', '');
        if ($apiKey === '') {
            return [
                'ok' => false,
                'count' => 0,
                'message' => 'GOOGLE_PLACES_API_KEY belum dikonfigurasi pada file .env.',
            ];
        }

        if (!$force && $workshop->image && !str_starts_with((string) $workshop->image, 'http')) {
            return [
                'ok' => true,
                'count' => 0,
                'message' => 'Bengkel sudah memiliki foto lokal. Gunakan --force untuk memperbarui.',
            ];
        }

        $query = trim($workshop->name . ' ' . ($workshop->city?->name ?? '') . ' ' . $workshop->address);

        $searchPayload = [
            'textQuery' => $query,
            'languageCode' => 'id',
            'maxResultCount' => 1,
        ];

        if ($workshop->latitude && $workshop->longitude) {
            $searchPayload['locationBias'] = [
                'circle' => [
                    'center' => [
                        'latitude' => (float) $workshop->latitude,
                        'longitude' => (float) $workshop->longitude,
                    ],
                    'radius' => 5000.0,
                ],
            ];
        }

        try {
            $response = Http::timeout(12)
                ->withHeaders([
                    'X-Goog-Api-Key' => $apiKey,
                    'X-Goog-FieldMask' => 'places.id,places.displayName,places.photos',
                ])
                ->post('https://places.googleapis.com/v1/places:searchText', $searchPayload);

            if (!$response->successful()) {
                return [
                    'ok' => false,
                    'count' => 0,
                    'message' => 'Google Places API mengembalikan status HTTP ' . $response->status() . '.',
                ];
            }

            $places = $response->json('places', []);
            if (empty($places) || empty($places[0]['photos'])) {
                return [
                    'ok' => false,
                    'count' => 0,
                    'message' => 'Foto resmi Google Places tidak ditemukan untuk bengkel ini.',
                ];
            }

            $savedPaths = [];
            $photos = array_slice($places[0]['photos'], 0, 3);

            foreach ($photos as $idx => $photo) {
                $photoName = $photo['name'] ?? null;
                if (!$photoName) {
                    continue;
                }

                $mediaRes = Http::timeout(15)->get("https://places.googleapis.com/v1/{$photoName}/media", [
                    'maxWidthPx' => 1000,
                    'key' => $apiKey,
                ]);

                if (!$mediaRes->successful()) {
                    continue;
                }

                $ext = str_contains((string) $mediaRes->header('Content-Type'), 'png') ? 'png' : 'jpg';
                $filename = 'workshops/google/' . $workshop->id . '-' . ($idx + 1) . '-' . Str::random(6) . '.' . $ext;
                Storage::disk('public')->put($filename, $mediaRes->body());
                $savedPaths[] = $filename;
            }

            if (empty($savedPaths)) {
                return [
                    'ok' => false,
                    'count' => 0,
                    'message' => 'Gagal mengunduh file foto dari Google Places Media API.',
                ];
            }

            $workshop->update([
                'image' => $savedPaths[0],
                'gallery' => count($savedPaths) > 1 ? array_slice($savedPaths, 1) : $workshop->gallery,
            ]);

            return [
                'ok' => true,
                'count' => count($savedPaths),
                'message' => count($savedPaths) . ' foto Google Places berhasil disinkronkan untuk ' . $workshop->name . '.',
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'count' => 0,
                'message' => 'Terjadi kendala koneksi ke Google Places API: ' . $e->getMessage(),
            ];
        }
    }
}
