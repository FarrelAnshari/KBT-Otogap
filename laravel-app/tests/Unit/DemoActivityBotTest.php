<?php

namespace Tests\Unit;

use App\Services\DemoActivityBotService;
use PHPUnit\Framework\TestCase;

class DemoActivityBotTest extends TestCase
{
    public function test_choose_wave_size_always_returns_between_1_and_3_when_unforced(): void
    {
        for ($i = 0; $i < 40; $i++) {
            $size = DemoActivityBotService::chooseWaveSize();
            $this->assertGreaterThanOrEqual(1, $size);
            $this->assertLessThanOrEqual(3, $size);
        }
    }

    public function test_choose_wave_size_clamps_forced_values(): void
    {
        $this->assertSame(1, DemoActivityBotService::chooseWaveSize(0));
        $this->assertSame(2, DemoActivityBotService::chooseWaveSize(2));
        $this->assertSame(5, DemoActivityBotService::chooseWaveSize(12));
    }
}
