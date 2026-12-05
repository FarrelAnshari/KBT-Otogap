<?php

namespace Tests\Unit;

use App\Services\DashboardMetricsService;
use Tests\TestCase;

class DashboardMetricsServiceTest extends TestCase
{
    public function test_format_rupiah_formats_indonesian_currency_cleanly(): void
    {
        $this->assertSame('Rp0', DashboardMetricsService::formatRupiah(0));
        $this->assertSame('Rp75.000', DashboardMetricsService::formatRupiah(75000));
        $this->assertSame('Rp17.680.000', DashboardMetricsService::formatRupiah(17680000));
    }

    public function test_detect_browser_identifies_common_user_agents(): void
    {
        $this->assertSame('Opera', DashboardMetricsService::detectBrowser('Mozilla/5.0 Chrome/124.0 OPR/108.0'));
        $this->assertSame('Edge', DashboardMetricsService::detectBrowser('Mozilla/5.0 Chrome/124.0 Edg/124.0'));
        $this->assertSame('Chrome', DashboardMetricsService::detectBrowser('Mozilla/5.0 Chrome/124.0 Safari/537.36'));
        $this->assertSame('Firefox', DashboardMetricsService::detectBrowser('Mozilla/5.0 Gecko/20100101 Firefox/125.0'));
        $this->assertSame('Safari', DashboardMetricsService::detectBrowser('Mozilla/5.0 AppleWebKit/605.1.15 Safari/605.1.15'));
        $this->assertSame('Other', DashboardMetricsService::detectBrowser(null));
        $this->assertSame('Other', DashboardMetricsService::detectBrowser(''));
    }

    public function test_status_step_index_maps_booking_lifecycle_statuses(): void
    {
        $this->assertSame(0, DashboardMetricsService::statusStepIndex('pending'));
        $this->assertSame(1, DashboardMetricsService::statusStepIndex('confirmed'));
        $this->assertSame(2, DashboardMetricsService::statusStepIndex('on_process'));
        $this->assertSame(3, DashboardMetricsService::statusStepIndex('completed'));
        $this->assertSame(0, DashboardMetricsService::statusStepIndex('cancelled'));
    }
}
