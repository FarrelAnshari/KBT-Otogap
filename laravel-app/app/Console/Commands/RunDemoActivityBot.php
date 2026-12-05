<?php

namespace App\Console\Commands;

use App\Services\DemoActivityBotService;
use Illuminate\Console\Command;

class RunDemoActivityBot extends Command
{
    protected $signature = 'otogap:bot-tick {--count= : Jumlah aksi simulasi dalam satu gelombang (1-5)}';

    protected $description = 'Simulasikan aktivitas acak multi-peran (customer, bengkel, admin) dan buat notifikasi real-time';

    public function handle(DemoActivityBotService $bot): int
    {
        $forced = $this->option('count') !== null ? (int) $this->option('count') : null;
        $result = $bot->tick(null, $forced);

        $this->info('Gelombang bot selesai: ' . count($result['events']) . ' aksi dieksekusi.');
        foreach ($result['events'] as $event) {
            $this->line(" - [{$event['role']}] {$event['title']} ({$event['summary']})");
        }

        return self::SUCCESS;
    }
}
