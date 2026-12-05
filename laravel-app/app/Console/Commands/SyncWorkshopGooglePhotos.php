<?php

namespace App\Console\Commands;

use App\Models\Workshop;
use App\Services\GooglePlacesPhotoService;
use Illuminate\Console\Command;

class SyncWorkshopGooglePhotos extends Command
{
    protected $signature = 'workshops:sync-google-photos {--id= : ID bengkel tertentu} {--force : Timpa foto yang sudah ada}';

    protected $description = 'Ambil foto resmi bengkel dari Google Places API (New) dan simpan ke storage publik';

    public function handle(GooglePlacesPhotoService $service): int
    {
        $query = Workshop::with('city');
        if ($id = $this->option('id')) {
            $query->where('id', (int) $id);
        }

        $workshops = $query->get();
        if ($workshops->isEmpty()) {
            $this->warn('Tidak ada bengkel yang sesuai.');
            return self::SUCCESS;
        }

        $force = (bool) $this->option('force');
        foreach ($workshops as $workshop) {
            $res = $service->syncForWorkshop($workshop, $force);
            if ($res['ok']) {
                $this->info("[OK] {$workshop->name}: {$res['message']}");
            } else {
                $this->warn("[SKIP/ERR] {$workshop->name}: {$res['message']}");
            }
        }

        return self::SUCCESS;
    }
}
