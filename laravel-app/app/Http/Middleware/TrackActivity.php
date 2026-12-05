<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Activity;
use Illuminate\Support\Str;

class TrackActivity
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Only track GET requests to avoid tracking API calls
        if ($request->isMethod('GET') && !$request->expectsJson()) {
            try {
                Activity::create([
                    'session_id' => session()->getId(),
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'url' => $request->fullUrl(),
                    'method' => $request->method(),
                    'visited_at' => now(),
                ]);
            } catch (\Throwable $e) {
                // Never break page rendering when activity logging is unavailable
            }
        }

        return $response;
    }
}