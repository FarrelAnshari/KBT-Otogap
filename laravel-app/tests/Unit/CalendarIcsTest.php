<?php

namespace Tests\Unit;

use App\Support\CalendarIcs;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\TestCase;

class CalendarIcsTest extends TestCase
{
    public function test_build_event_generates_valid_icalendar_with_crlf_and_utc_times(): void
    {
        $start = CarbonImmutable::parse('2026-08-15 09:00:00', 'Asia/Jakarta');
        $ics = CalendarIcs::buildEvent(
            'OTG-TEST@otogap.com',
            'Servis OtoGap: Bengkel Maju, Jaya',
            "Ganti oli; cek rem\nMobil Avanza",
            'Jl. Merdeka No. 10, Malang',
            $start,
            90
        );

        $this->assertStringContainsString("BEGIN:VCALENDAR\r\n", $ics);
        $this->assertStringContainsString("BEGIN:VEVENT\r\n", $ics);
        $this->assertStringContainsString("UID:OTG-TEST@otogap.com\r\n", $ics);
        // 09:00 WIB (UTC+7) -> 02:00 UTC; +90m -> 03:30 UTC
        $this->assertStringContainsString("DTSTART:20260815T020000Z\r\n", $ics);
        $this->assertStringContainsString("DTEND:20260815T033000Z\r\n", $ics);
        $this->assertStringContainsString('SUMMARY:Servis OtoGap: Bengkel Maju\, Jaya', $ics);
        $this->assertStringContainsString('DESCRIPTION:Ganti oli\; cek rem\nMobil Avanza', $ics);
        $this->assertStringContainsString("END:VCALENDAR\r\n", $ics);
    }
}
