<?php

namespace Tests\Unit;

use App\Support\ServiceEstimator;
use PHPUnit\Framework\TestCase;

class ServiceEstimatorTest extends TestCase
{
    public function test_estimate_handles_empty_selection(): void
    {
        $res = ServiceEstimator::estimate([]);

        $this->assertSame(0, $res['count']);
        $this->assertSame(0, $res['min_total']);
        $this->assertSame(0, $res['max_total']);
        $this->assertSame('Rp0', $res['formatted_range']);
    }

    public function test_estimate_sums_single_and_multiple_categories(): void
    {
        $fixedSingle = ServiceEstimator::estimate([
            ['min_price' => 75000, 'max_price' => 75000],
        ]);
        $this->assertSame(1, $fixedSingle['count']);
        $this->assertSame(75000, $fixedSingle['min_total']);
        $this->assertSame(75000, $fixedSingle['max_total']);
        $this->assertSame('Rp75.000', $fixedSingle['formatted_range']);

        $multi = ServiceEstimator::estimate([
            ['min_price' => 75000, 'max_price' => 150000],
            ['min_price' => 100000, 'max_price' => 300000],
        ]);
        $this->assertSame(2, $multi['count']);
        $this->assertSame(175000, $multi['min_total']);
        $this->assertSame(450000, $multi['max_total']);
        $this->assertSame('Rp175.000 – Rp450.000', $multi['formatted_range']);
    }
}
