<?php

namespace App\Http\Controllers;

use App\Models\Workshop;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $staticUrls = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => route('workshops.index'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => route('workshops.compare'), 'priority' => '0.6', 'changefreq' => 'weekly'],
            ['loc' => route('layanan'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('promos.index'), 'priority' => '0.8', 'changefreq' => 'daily'],
            ['loc' => route('emergency.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('tentang'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => route('legal.privacy'), 'priority' => '0.4', 'changefreq' => 'yearly'],
            ['loc' => route('legal.terms'), 'priority' => '0.4', 'changefreq' => 'yearly'],
        ];

        $workshops = collect();
        try {
            $workshops = Workshop::active()
                ->select(['slug', 'updated_at'])
                ->orderByDesc('updated_at')
                ->get();
        } catch (\Throwable $e) {
            $workshops = collect();
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($staticUrls as $item) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . e($item['loc']) . "</loc>\n";
            $xml .= '    <changefreq>' . $item['changefreq'] . "</changefreq>\n";
            $xml .= '    <priority>' . $item['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }

        foreach ($workshops as $workshop) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . e(route('workshops.show', $workshop->slug)) . "</loc>\n";
            if ($workshop->updated_at) {
                $xml .= '    <lastmod>' . $workshop->updated_at->toAtomString() . "</lastmod>\n";
            }
            $xml .= "    <changefreq>weekly</changefreq>\n";
            $xml .= "    <priority>0.8</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
