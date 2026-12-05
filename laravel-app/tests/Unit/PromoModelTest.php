<?php

namespace Tests\Unit;

use App\Models\Promo;
use Carbon\Carbon;
use Tests\TestCase;

class PromoModelTest extends TestCase
{
    public function test_calculate_discount_for_percent_with_and_without_cap(): void
    {
        $capped = new Promo([
            'discount_type' => 'percent',
            'discount_value' => 20,
            'max_discount' => 100000,
        ]);

        $this->assertSame(40000, $capped->calculateDiscount(200000));
        $this->assertSame(100000, $capped->calculateDiscount(900000));

        $uncapped = new Promo([
            'discount_type' => 'percent',
            'discount_value' => 15,
            'max_discount' => null,
        ]);

        $this->assertSame(75000, $uncapped->calculateDiscount(500000));
    }

    public function test_calculate_discount_for_fixed_and_zero_subtotal(): void
    {
        $fixed = new Promo([
            'discount_type' => 'fixed',
            'discount_value' => 50000,
        ]);

        $this->assertSame(50000, $fixed->calculateDiscount(120000));
        $this->assertSame(30000, $fixed->calculateDiscount(30000));
        $this->assertSame(0, $fixed->calculateDiscount(0));
        $this->assertSame(0, $fixed->calculateDiscount(-5000));
    }

    public function test_is_usable_now_checks_active_expiry_and_usage_limit(): void
    {
        $active = new Promo([
            'is_active' => true,
            'used_count' => 2,
            'usage_limit' => 5,
            'expires_at' => Carbon::now()->addDay(),
        ]);
        $this->assertTrue($active->isUsableNow());

        $inactive = new Promo([
            'is_active' => false,
            'used_count' => 0,
            'usage_limit' => null,
        ]);
        $this->assertFalse($inactive->isUsableNow());

        $expired = new Promo([
            'is_active' => true,
            'expires_at' => Carbon::now()->subMinute(),
        ]);
        $this->assertFalse($expired->isUsableNow());

        $exhausted = new Promo([
            'is_active' => true,
            'used_count' => 10,
            'usage_limit' => 10,
        ]);
        $this->assertFalse($exhausted->isUsableNow());
    }
}
