<?php

namespace Tests\Unit;

use App\Support\WorkshopCalendar;
use Carbon\Carbon;
use Tests\TestCase;

class WorkshopCalendarTest extends TestCase
{
    public function test_resolve_day_hours_supports_indonesian_english_and_defaults(): void
    {
        $hours = ['senin' => '09:00 - 18:00', 'sunday' => '10:00 - 14:00'];

        $this->assertSame('09:00 - 18:00', WorkshopCalendar::resolveDayHours($hours, 1));
        $this->assertSame('10:00 - 14:00', WorkshopCalendar::resolveDayHours($hours, 0));
        $this->assertSame('08:00 - 17:00', WorkshopCalendar::resolveDayHours($hours, 3));
        $this->assertSame('Tutup', WorkshopCalendar::resolveDayHours(null, 0));
    }

    public function test_parse_slot_hours_builds_hourly_slots_and_detects_closed(): void
    {
        $open = WorkshopCalendar::parseSlotHours('08:00 - 12:00');
        $this->assertFalse($open['closed']);
        $this->assertSame(['08:00', '09:00', '10:00', '11:00'], $open['slots']);

        $closed = WorkshopCalendar::parseSlotHours('Tutup');
        $this->assertTrue($closed['closed']);
        $this->assertSame([], $closed['slots']);

        $invalid = WorkshopCalendar::parseSlotHours('17:00 - 09:00');
        $this->assertTrue($invalid['closed']);
    }

    public function test_occupancy_state_classifies_capacity_thresholds(): void
    {
        $this->assertSame('closed', WorkshopCalendar::occupancyState(0, 2, true));
        $this->assertSame('empty', WorkshopCalendar::occupancyState(0, 4, false));
        $this->assertSame('open', WorkshopCalendar::occupancyState(1, 4, false));
        $this->assertSame('busy', WorkshopCalendar::occupancyState(2, 4, false));
        $this->assertSame('full', WorkshopCalendar::occupancyState(4, 4, false));
    }

    public function test_build_week_days_returns_seven_days_starting_monday(): void
    {
        $days = WorkshopCalendar::buildWeekDays(Carbon::parse('2026-12-05'));
        $this->assertCount(7, $days);
        $this->assertSame('2026-11-30', $days[0]->toDateString());
        $this->assertSame('2026-12-06', $days[6]->toDateString());
    }
}
