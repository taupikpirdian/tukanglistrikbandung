<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;

class SitemapController extends Controller
{
    /**
     * Generate XML sitemap
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Set cache if needed in production
        // $cachedSitemap = Cache::remember('sitemap', 60*24, function () {
        //     return $this->buildSitemap();
        // });
        
        $sitemap = $this->buildSitemap();
        
        return response($sitemap)
            ->header('Content-Type', 'text/xml');
    }
    
    /**
     * Build the sitemap XML content
     *
     * @return string
     */
    private function buildSitemap()
    {
        $sitemap = '<?xml version="1.0" encoding="UTF-8"?>';
        $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        
        // Add homepage
        $sitemap .= $this->addUrl(URL::to('/'), '1.0', 'daily', date('Y-m-d'));
        
        // Add service pages
        $services = Service::all();
        foreach ($services as $service) {
            $sitemap .= $this->addUrl(
                route('service.detail', $service->slug),
                '0.8',
                'weekly',
                $service->updated_at->format('Y-m-d')
            );
        }
        
        // Add other important pages
        // Example: $sitemap .= $this->addUrl(URL::to('/about'), '0.7', 'monthly', date('Y-m-d'));
        
        $sitemap .= '</urlset>';
        
        return $sitemap;
    }
    
    /**
     * Generate a sitemap URL entry
     *
     * @param string $url
     * @param string $priority
     * @param string $changeFreq
     * @param string $lastMod
     * @return string
     */
    private function addUrl($url, $priority, $changeFreq, $lastMod)
    {
        return 
            '<url>' .
                '<loc>' . htmlspecialchars($url) . '</loc>' .
                '<lastmod>' . $lastMod . '</lastmod>' .
                '<changefreq>' . $changeFreq . '</changefreq>' .
                '<priority>' . $priority . '</priority>' .
            '</url>';
    }
}