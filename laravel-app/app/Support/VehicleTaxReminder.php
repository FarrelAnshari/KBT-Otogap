<?php

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonInterface;

class VehicleTaxReminder
{
    /**
     * Classify annual STNK / vehicle tax deadline status.
     *
     * @return array{status: string, days: ?int, badge: string, label: string}
     */
    public static function classify(?CarbonInterface $dueDate, ?CarbonInterface $today = null): array
    {
        if (!$dueDate) {
            return [
                'status' => 'none',
                'days' => null,
                'badge' => 'gray',
                'label' => 'Belum diatur',
            ];
        }

        $baseToday = ($today ? Carbon::instance($today) : Carbon::today())->startOfDay();
        $target = Carbon::instance($dueDate)->startOfDay();
        $days = (int) $baseToday->diffInDays($target, false);

        if ($days < 0) {
            return [
                'status' => 'overdue',
                'days' => $days,
                'badge' => 'red',
                'label' => 'STNK lewat ' . abs($days) . ' hari',
            ];
        }

        if ($days === 0) {
            return [
                'status' => 'overdue',
                'days' => 0,
                'badge' => 'red',
                'label' => 'STNK jatuh tempo hari ini',
            ];
        }

        if ($days <= 30) {
            return [
                'status' => 'due_soon',
                'days' => $days,
                'badge' => 'yellow',
                'label' => 'STNK H-' . $days . ' hari lagi',
            ];
        }

        return [
            'status' => 'upcoming',
            'days' => $days,
            'badge' => 'green',
            'label' => 'STNK aktif (' . $days . ' hari lagi)',
        ];
    }

    public static function isServiceCompatible(string $vehicleCategory, ?string $serviceVehicleType): bool
    {
        $cat = strtolower(trim($vehicleCategory));
        $svcType = strtolower(trim((string) $serviceVehicleType));

        if ($svcType === '' || $svcType === 'semua') {
            return true;
        }

        return $cat === $svcType;
    }
}
