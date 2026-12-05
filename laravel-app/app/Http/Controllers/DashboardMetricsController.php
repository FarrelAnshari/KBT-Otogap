<?php

namespace App\Http\Controllers;

use App\Services\DashboardMetricsService;
use Illuminate\Http\JsonResponse;

class DashboardMetricsController extends Controller
{
    public function show(DashboardMetricsService $service): JsonResponse
    {
        return response()
            ->json($service->forUser(auth()->user()))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }
}
