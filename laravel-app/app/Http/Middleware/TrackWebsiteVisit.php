<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\WebsiteVisit;

class TrackWebsiteVisit
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Skip tracking for certain paths
        if ($this->shouldSkipTracking($request)) {
            return $response;
        }

        // Only track GET requests
        if (!$request->isMethod('GET')) {
            return $response;
        }

        // Only track once per session (new visitor)
        if (session()->has('website_visit_tracked')) {
            return $response;
        }

        // Get page name from route or URL
        $page = $this->getPageName($request);

        if ($page) {
            try {
                WebsiteVisit::create([
                    'ip_address' => $request->ip(),
                    'user_id' => auth()->check() ? auth()->id() : null,
                    'page' => $page,
                    'user_agent' => $request->userAgent(),
                    'visited_at' => now(),
                ]);

                // Mark as tracked for this session
                session()->put('website_visit_tracked', true);
            } catch (\Throwable $e) {
                // Ignore visit-tracking DB failures so public pages stay accessible
            }
        }

        return $response;
    }

    private function shouldSkipTracking(Request $request): bool
    {
        $path = $request->path();

        // Skip API routes
        if (str_starts_with($path, 'api/')) {
            return true;
        }

        // Skip storage files
        if (str_starts_with($path, 'storage/')) {
            return true;
        }

        // Skip assets
        if (str_starts_with($path, 'css/') || 
            str_starts_with($path, 'js/') || 
            str_starts_with($path, 'images/') ||
            str_starts_with($path, 'build/') ||
            str_ends_with($path, '.css') ||
            str_ends_with($path, '.js') ||
            str_ends_with($path, '.png') ||
            str_ends_with($path, '.jpg') ||
            str_ends_with($path, '.ico') ||
            in_array($path, ['sitemap.xml', 'sw.js', 'manifest.json', 'offline'], true)) {
            return true;
        }

        return false;
    }

    private function getPageName(Request $request): ?string
    {
        $path = $request->path();
        
        // Map URL paths to page names
        $pageMap = [
            '/' => 'Home',
            'bengkel' => 'Workshops',
            'bengkel/*' => 'Workshop Detail',
            'layanan' => 'Services',
            'tentang' => 'About',
            'booking/*' => 'Booking',
            'dashboard' => 'Dashboard',
            'profile' => 'Profile',
            'login' => 'Login',
            'register' => 'Register',
        ];

        // Check exact matches first
        if (isset($pageMap[$path])) {
            return $pageMap[$path];
        }

        // Check pattern matches
        foreach ($pageMap as $pattern => $name) {
            if (str_contains($pattern, '*')) {
                $pattern = str_replace('*', '.*', $pattern);
                if (preg_match("#^{$pattern}$#", $path)) {
                    return $name;
                }
            }
        }

        return $path;
    }
}