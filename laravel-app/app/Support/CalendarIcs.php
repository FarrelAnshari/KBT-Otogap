<?php

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonInterface;

class CalendarIcs
{
    public static function buildEvent(
        string $uid,
        string $summary,
        string $description,
        string $location,
        CarbonInterface $start,
        int $durationMinutes = 60
    ): string {
        $startUtc = Carbon::instance($start)->utc();
        $endUtc = $startUtc->copy()->addMinutes(max(15, $durationMinutes));
        $stampUtc = Carbon::now('UTC');

        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//OtoGap//Booking Kalender//ID',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            'UID:' . self::escape($uid),
            'DTSTAMP:' . $stampUtc->format('Ymd\THis\Z'),
            'DTSTART:' . $startUtc->format('Ymd\THis\Z'),
            'DTEND:' . $endUtc->format('Ymd\THis\Z'),
            'SUMMARY:' . self::escape($summary),
            'DESCRIPTION:' . self::escape($description),
            'LOCATION:' . self::escape($location),
            'END:VEVENT',
            'END:VCALENDAR',
        ];

        return implode("\r\n", $lines) . "\r\n";
    }

    private static function escape(string $text): string
    {
        $normalized = str_replace(["\r\n", "\r", "\n"], '\\n', $text);
        $normalized = str_replace(['\\', ',', ';'], ['\\\\', '\\,', '\\;'], $normalized);

        // Restore literal \n escape sequence after backslash escaping
        return str_replace('\\\\n', '\\n', $normalized);
    }
}
