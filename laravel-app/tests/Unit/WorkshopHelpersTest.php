<?php

namespace Tests\Unit;

use App\Models\Workshop;
use Carbon\Carbon;
use Tests\TestCase;

class WorkshopHelpersTest extends TestCase
{
    public function test_haversine_sql_contains_clamping_and_earth_radius(): void
    {
        $sql = Workshop::haversineSql();

        $this->assertStringContainsString('6371', $sql);
        $this->assertStringContainsString('GREATEST(-1, LEAST(1,', $sql);
        $this->assertStringContainsString('acos', $sql);
    }

    public function test_is_open_now_supports_indonesian_and_english_keys_and_tutup(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 4, 10, 30, 0)); // Friday

        $idWorkshop = new Workshop([
            'opening_hours' => ['Jumat' => '08:00 - 17:00'],
        ]);
        $this->assertSame('08:00 - 17:00', $idWorkshop->today_hours);
        $this->assertTrue($idWorkshop->isOpenNow());

        $enWorkshop = new Workshop([
            'opening_hours' => ['friday' => '09:00 - 16:00'],
        ]);
        $this->assertSame('09:00 - 16:00', $enWorkshop->today_hours);
        $this->assertTrue($enWorkshop->isOpenNow());

        $closedWorkshop = new Workshop([
            'opening_hours' => ['jumat' => 'Tutup'],
        ]);
        $this->assertSame('Tutup', $closedWorkshop->today_hours);
        $this->assertFalse($closedWorkshop->isOpenNow());

        Carbon::setTestNow();
    }

    public function test_gallery_urls_returns_three_distinct_urls_prioritizing_custom_gallery(): void
    {
        $workshop = new Workshop([
            'gallery' => ['workshops/gallery/custom-1.jpg', 'workshops/gallery/custom-2.jpg'],
        ]);
        $workshop->id = 1;

        $urls = $workshop->gallery_urls;

        $this->assertCount(3, $urls);
        $this->assertSame(array_values(array_unique($urls)), $urls);
        $this->assertStringContainsString('storage/workshops/gallery/custom-1.jpg', $urls[1]);
        $this->assertStringContainsString('storage/workshops/gallery/custom-2.jpg', $urls[2]);
    }
}
