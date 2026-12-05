<?php

namespace Tests\Unit;

use App\Support\VehicleTaxReminder;
use Carbon\Carbon;
use Tests\TestCase;

class VehicleTaxReminderTest extends TestCase
{
    public function test_classify_handles_null_overdue_due_soon_and_upcoming_dates(): void
    {
        $today = Carbon::parse('2026-12-05');

        $none = VehicleTaxReminder::classify(null, $today);
        $this->assertSame('none', $none['status']);
        $this->assertSame('gray', $none['badge']);

        $overdue = VehicleTaxReminder::classify(Carbon::parse('2026-12-01'), $today);
        $this->assertSame('overdue', $overdue['status']);
        $this->assertSame('red', $overdue['badge']);
        $this->assertSame(-4, $overdue['days']);

        $dueToday = VehicleTaxReminder::classify(Carbon::parse('2026-12-05'), $today);
        $this->assertSame('overdue', $dueToday['status']);
        $this->assertSame('STNK jatuh tempo hari ini', $dueToday['label']);

        $dueSoon = VehicleTaxReminder::classify(Carbon::parse('2027-01-04'), $today);
        $this->assertSame('due_soon', $dueSoon['status']);
        $this->assertSame('yellow', $dueSoon['badge']);
        $this->assertSame(30, $dueSoon['days']);

        $upcoming = VehicleTaxReminder::classify(Carbon::parse('2027-03-01'), $today);
        $this->assertSame('upcoming', $upcoming['status']);
        $this->assertSame('green', $upcoming['badge']);
    }

    public function test_is_service_compatible_matches_vehicle_category_and_semua(): void
    {
        $this->assertTrue(VehicleTaxReminder::isServiceCompatible('mobil', 'mobil'));
        $this->assertTrue(VehicleTaxReminder::isServiceCompatible('motor', 'semua'));
        $this->assertTrue(VehicleTaxReminder::isServiceCompatible('motor', null));
        $this->assertFalse(VehicleTaxReminder::isServiceCompatible('motor', 'mobil'));
        $this->assertFalse(VehicleTaxReminder::isServiceCompatible('mobil', 'motor'));
    }
}
