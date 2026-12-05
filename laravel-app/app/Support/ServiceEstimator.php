<?php

namespace App\Support;

class ServiceEstimator
{
    /**
     * Sum min/max prices across selected service category descriptors.
     *
     * @param  array<int, array{min_price?: int|float|null, max_price?: int|float|null}>  $selectedCategories
     * @return array{count: int, min_total: int, max_total: int, formatted_range: string}
     */
    public static function estimate(array $selectedCategories): array
    {
        $count = 0;
        $minTotal = 0;
        $maxTotal = 0;

        foreach ($selectedCategories as $item) {
            if (!is_array($item)) {
                continue;
            }
            $min = max(0, (int) ($item['min_price'] ?? 0));
            $max = max($min, (int) ($item['max_price'] ?? $min));
            $minTotal += $min;
            $maxTotal += $max;
            $count++;
        }

        if ($count === 0) {
            $formatted = 'Rp0';
        } elseif ($minTotal === $maxTotal) {
            $formatted = 'Rp' . number_format($minTotal, 0, ',', '.');
        } else {
            $formatted = 'Rp' . number_format($minTotal, 0, ',', '.') . ' – Rp' . number_format($maxTotal, 0, ',', '.');
        }

        return [
            'count' => $count,
            'min_total' => $minTotal,
            'max_total' => $maxTotal,
            'formatted_range' => $formatted,
        ];
    }
}
