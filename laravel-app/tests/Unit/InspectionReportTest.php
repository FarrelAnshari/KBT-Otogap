<?php

namespace Tests\Unit;

use App\Support\InspectionReport;
use PHPUnit\Framework\TestCase;

class InspectionReportTest extends TestCase
{
    public function test_normalize_maps_all_five_items_and_rejects_invalid_statuses(): void
    {
        $normalized = InspectionReport::normalize([
            'oli_mesin' => 'GANTI',
            'sistem_rem' => 'pantau',
            'kondisi_ban' => 'invalid_value',
            'aki_kelistrikan' => 'baik',
        ]);

        $this->assertCount(5, $normalized);
        $this->assertSame('ganti', $normalized['oli_mesin']);
        $this->assertSame('pantau', $normalized['sistem_rem']);
        $this->assertSame('baik', $normalized['kondisi_ban']);
        $this->assertSame('baik', $normalized['aki_kelistrikan']);
        $this->assertSame('baik', $normalized['filter_udara']);
    }

    public function test_summary_counts_each_inspection_status(): void
    {
        $summary = InspectionReport::summary([
            'oli_mesin' => 'ganti',
            'sistem_rem' => 'pantau',
            'kondisi_ban' => 'baik',
            'aki_kelistrikan' => 'baik',
            'filter_udara' => 'pantau',
        ]);

        $this->assertSame(['baik' => 2, 'pantau' => 2, 'ganti' => 1], $summary);
    }
}
