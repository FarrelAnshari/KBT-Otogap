<?php

namespace Tests\Unit;

use App\Support\PromoCode;
use PHPUnit\Framework\TestCase;

class PromoCodeTest extends TestCase
{
    public function test_hemat20_applies_20_percent_discount_with_cap(): void
    {
        $res = PromoCode::evaluate('HEMAT20', 200000, 1);
        $this->assertTrue($res['valid']);
        $this->assertSame('HEMAT20', $res['code']);
        $this->assertSame(40000, $res['discount']);

        $capped = PromoCode::evaluate('hemat20', 1000000, 1);
        $this->assertTrue($capped['valid']);
        $this->assertSame('HEMAT20', $capped['code']);
        $this->assertSame(100000, $capped['discount']);
    }

    public function test_servis10_applies_10_percent_discount_with_cap(): void
    {
        $res = PromoCode::evaluate('SERVIS10', 150000, 1);
        $this->assertTrue($res['valid']);
        $this->assertSame('SERVIS10', $res['code']);
        $this->assertSame(15000, $res['discount']);

        $capped = PromoCode::evaluate(' servis10 ', 900000, 1);
        $this->assertTrue($capped['valid']);
        $this->assertSame(50000, $capped['discount']);
    }

    public function test_empty_code_zero_subtotal_and_unknown_code_fail_cleanly(): void
    {
        $empty = PromoCode::evaluate('', 100000, 1);
        $this->assertFalse($empty['valid']);
        $this->assertSame(0, $empty['discount']);

        $zero = PromoCode::evaluate('HEMAT20', 0, 1);
        $this->assertFalse($zero['valid']);
        $this->assertSame(0, $zero['discount']);

        $unknown = PromoCode::evaluate('INVALID99', 200000, 1);
        $this->assertFalse($unknown['valid']);
        $this->assertNull($unknown['code']);
        $this->assertSame(0, $unknown['discount']);
    }
}
