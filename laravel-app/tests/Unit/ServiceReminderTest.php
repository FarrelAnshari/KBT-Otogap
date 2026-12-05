<?php

namespace Tests\Unit;

use App\Support\ServiceReminder;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\TestCase;

class ServiceReminderTest extends TestCase
{
    public function test_returns_none_when_next_date_is_null(): void
    {
        $res = ServiceReminder::classify(null, CarbonImmutable::parse('2026-07-01'));
        $this->assertSame('none', $res['status']);
        $this->assertNull($res['days']);
    }

    public function test_detects_overdue_for_past_and_same_day_dates(): void
    {
        $today = CarbonImmutable::parse('2026-07-10 14:30:00');

        $past = ServiceReminder::classify(CarbonImmutable::parse('2026-07-07'), $today);
        $this->assertSame('overdue', $past['status']);
        $this->assertSame(-3, $past['days']);
        $this->assertSame('Terlambat 3 hari', $past['label']);

        $sameDay = ServiceReminder::classify(CarbonImmutable::parse('2026-07-10 08:00:00'), $today);
        $this->assertSame('overdue', $sameDay['status']);
        $this->assertSame(0, $sameDay['days']);
        $this->assertSame('Jadwal hari ini', $sameDay['label']);
    }

    public function test_detects_due_soon_within_14_days_and_upcoming_beyond(): void
    {
        $today = CarbonImmutable::parse('2026-07-10');

        $dueSoon = ServiceReminder::classify(CarbonImmutable::parse('2026-07-24'), $today);
        $this->assertSame('due_soon', $dueSoon['status']);
        $this->assertSame(14, $dueSoon['days']);
        $this->assertSame('H-14 hari lagi', $dueSoon['label']);

        $upcoming = ServiceReminder::classify(CarbonImmutable::parse('2026-07-25'), $today);
        $this->assertSame('upcoming', $upcoming['status']);
        $this->assertSame(15, $upcoming['days']);
        $this->assertSame('15 hari lagi', $upcoming['label']);
    }
}
