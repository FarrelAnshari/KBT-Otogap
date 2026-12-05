<?php

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonInterface;

class ServiceReminder
{
    public static function classify(?CarbonInterface $nextDate, ?CarbonInterface $today = null): array
    {
        if (!$nextDate) {
            return [
                'status' => 'none',
                'days' => null,
                'label' => 'Belum dijadwalkan',
            ];
        }

        $baseToday = ($today ? Carbon::instance($today) : Carbon::today())->startOfDay();
        $target = Carbon::instance($nextDate)->startOfDay();
        $days = (int) $baseToday->diffInDays($target, false);

        if ($days < 0) {
            return [
                'status' => 'overdue',
                'days' => $days,
                'label' => 'Terlambat ' . abs($days) . ' hari',
            ];
        }

        if ($days === 0) {
            return [
                'status' => 'overdue',
                'days' => 0,
                'label' => 'Jadwal hari ini',
            ];
        }

        if ($days <= 14) {
            return [
                'status' => 'due_soon',
                'days' => $days,
                'label' => 'H-' . $days . ' hari lagi',
            ];
        }

        return [
            'status' => 'upcoming',
            'days' => $days,
            'label' => $days . ' hari lagi',
        ];
    }
}
