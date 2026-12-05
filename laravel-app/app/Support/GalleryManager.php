<?php

namespace App\Support;

class GalleryManager
{
    public const MAX_PHOTOS = 3;

    /**
     * Normalize non-empty paths from a stored gallery array.
     *
     * @return array<int, string>
     */
    public static function normalize(?array $existing): array
    {
        if (!is_array($existing)) {
            return [];
        }

        $clean = [];
        foreach ($existing as $path) {
            $trimmed = trim((string) $path);
            if ($trimmed !== '' && !in_array($trimmed, $clean, true)) {
                $clean[] = $trimmed;
            }
        }

        return array_values($clean);
    }

    /**
     * Append newly uploaded gallery paths up to the maximum limit.
     *
     * @param  array<int, string>  $added
     * @return array<int, string>
     */
    public static function merge(?array $existing, array $added, int $limit = self::MAX_PHOTOS): array
    {
        $merged = self::normalize($existing);

        foreach ($added as $path) {
            if (count($merged) >= $limit) {
                break;
            }
            $trimmed = trim((string) $path);
            if ($trimmed !== '' && !in_array($trimmed, $merged, true)) {
                $merged[] = $trimmed;
            }
        }

        return array_values($merged);
    }

    /**
     * Remove a photo at a specific zero-based index and return the updated list + removed path.
     *
     * @return array{gallery: array<int, string>, removed: ?string}
     */
    public static function removeAt(?array $existing, int $index): array
    {
        $clean = self::normalize($existing);

        if ($index < 0 || !array_key_exists($index, $clean)) {
            return ['gallery' => $clean, 'removed' => null];
        }

        $removed = $clean[$index];
        unset($clean[$index]);

        return [
            'gallery' => array_values($clean),
            'removed' => $removed,
        ];
    }

    public static function remainingSlots(?array $existing, int $limit = self::MAX_PHOTOS): int
    {
        return max(0, $limit - count(self::normalize($existing)));
    }
}
