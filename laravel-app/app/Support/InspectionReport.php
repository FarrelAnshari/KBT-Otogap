<?php

namespace App\Support;

class InspectionReport
{
    public const ITEMS = [
        'oli_mesin' => 'Oli Mesin',
        'sistem_rem' => 'Sistem Rem',
        'kondisi_ban' => 'Kondisi Ban',
        'aki_kelistrikan' => 'Aki & Kelistrikan',
        'filter_udara' => 'Filter Udara',
    ];

    public const STATUSES = [
        'baik' => 'Baik',
        'pantau' => 'Perlu Pantau',
        'ganti' => 'Wajib Ganti',
    ];

    public static function labels(): array
    {
        return self::ITEMS;
    }

    public static function normalize(array $input): array
    {
        $normalized = [];
        foreach (self::ITEMS as $key => $label) {
            $val = strtolower(trim((string) ($input[$key] ?? 'baik')));
            $normalized[$key] = array_key_exists($val, self::STATUSES) ? $val : 'baik';
        }

        return $normalized;
    }

    public static function summary(array $report): array
    {
        $counts = ['baik' => 0, 'pantau' => 0, 'ganti' => 0];
        foreach (self::ITEMS as $key => $label) {
            $status = $report[$key] ?? null;
            if (isset($counts[$status])) {
                $counts[$status]++;
            }
        }

        return $counts;
    }
}
