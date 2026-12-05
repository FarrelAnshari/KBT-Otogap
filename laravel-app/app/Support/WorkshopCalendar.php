<?php

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonInterface;

class WorkshopCalendar
{
    public static function resolveDayHours(?array $openingHours, int $dayOfWeek): string
    {
        $default = $dayOfWeek === 0 ? 'Tutup' : '08:00 - 17:00';
        if (!is_array($openingHours) || empty($openingHours)) {
            return $default;
        }

        $dayAliases = [
            0 => ['minggu', 'sunday'],
            1 => ['senin', 'monday'],
            2 => ['selasa', 'tuesday'],
            3 => ['rabu', 'wednesday'],
            4 => ['kamis', 'thursday'],
            5 => ['jumat', 'friday'],
            6 => ['sabtu', 'saturday'],
        ];

        $normalized = [];
        foreach ($openingHours as $key => $value) {
            $normalized[strtolower(trim((string) $key))] = trim((string) $value);
        }

        foreach ($dayAliases[$dayOfWeek] ?? [] as $alias) {
            if (!empty($normalized[$alias])) {
                return $normalized[$alias];
            }
        }

        return $default;
    }

    /**
     * @return array{closed: bool, open: int, close: int, slots: array<int, string>}
     */
    public static function parseSlotHours(string $hoursStr): array
    {
        $trimmed = trim($hoursStr);
        if ($trimmed === '' || strcasecmp($trimmed, 'Tutup') === 0 || strcasecmp($trimmed, 'Closed') === 0) {
            return ['closed' => true, 'open' => 0, 'close' => 0, 'slots' => []];
        }

        $parts = array_map('trim', explode('-', $trimmed));
        if (count($parts) !== 2) {
            return ['closed' => true, 'open' => 0, 'close' => 0, 'slots' => []];
        }

        try {
            $openHour = (int) Carbon::parse($parts[0])->format('G');
            $closeHour = (int) Carbon::parse($parts[1])->format('G');
        } catch (\Throwable $e) {
            return ['closed' => true, 'open' => 0, 'close' => 0, 'slots' => []];
        }

        if ($closeHour <= $openHour) {
            return ['closed' => true, 'open' => $openHour, 'close' => $closeHour, 'slots' => []];
        }

        $slots = [];
        for ($h = $openHour; $h < $closeHour; $h++) {
            $slots[] = sprintf('%02d:00', $h);
        }

        return [
            'closed' => false,
            'open' => $openHour,
            'close' => $closeHour,
            'slots' => $slots,
        ];
    }

    public static function occupancyState(int $booked, int $capacity, bool $isClosed): string
    {
        if ($isClosed) {
            return 'closed';
        }
        $safeCapacity = max(1, $capacity);
        if ($booked >= $safeCapacity) {
            return 'full';
        }
        if ($booked > 0 && $booked >= (int) ceil($safeCapacity / 2)) {
            return 'busy';
        }
        if ($booked > 0) {
            return 'open';
        }

        return 'empty';
    }

    /**
     * @return array<int, Carbon>
     */
    public static function buildWeekDays(CarbonInterface $weekStart): array
    {
        $start = Carbon::instance($weekStart)->startOfWeek(CarbonInterface::MONDAY);
        $days = [];
        for ($i = 0; $i < 7; $i++) {
            $days[] = $start->copy()->addDays($i);
        }

        return $days;
    }

    public static function formatShortDay(CarbonInterface $date): string
    {
        $dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $monthNames = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];

        return ($dayNames[$date->dayOfWeek] ?? $date->format('D')) . ', ' . $date->format('d') . ' ' . ($monthNames[$date->month] ?? $date->format('M'));
    }
}
