<?php

namespace App\Console\Commands;

use App\Domains\Course\Models\Course;
use App\Domains\Track\Models\Track;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class GenerateSitemap extends Command
{
    protected $signature = 'sitemap:generate';
    protected $description = 'Generate sitemap.xml for the website';

    public function handle()
    {
        $this->info('Generating sitemap...');

        $sitemap = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

        // Static pages
        $staticPages = [
            ['loc' => '/', 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => '/about', 'priority' => '0.5', 'changefreq' => 'monthly'],
            ['loc' => '/contact', 'priority' => '0.5', 'changefreq' => 'monthly'],
            ['loc' => '/courses', 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => '/tracks', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => '/login', 'priority' => '0.3', 'changefreq' => 'yearly'],
            ['loc' => '/register', 'priority' => '0.3', 'changefreq' => 'yearly'],
        ];

        foreach ($staticPages as $page) {
            $sitemap .= $this->generateUrlEntry($page);
        }

        // Tracks
        $tracks = Track::where('is_active', true)->get();
        foreach ($tracks as $track) {
            $sitemap .= $this->generateUrlEntry([
                'loc' => '/tracks/' . $track->slug,
                'priority' => '0.7',
                'changefreq' => 'weekly',
                'lastmod' => $track->updated_at->toAtomString(),
            ]);
        }

        // Courses
        $courses = Course::where('is_published', true)->get();
        foreach ($courses as $course) {
            $sitemap .= $this->generateUrlEntry([
                'loc' => '/courses/' . $course->slug,
                'priority' => '0.8',
                'changefreq' => 'weekly',
                'lastmod' => $course->updated_at->toAtomString(),
            ]);
        }

        $sitemap .= '</urlset>';

        // Write to file
        File::put(public_path('sitemap.xml'), $sitemap);

        $this->info('Sitemap generated successfully at public/sitemap.xml');

        return 0;
    }

    private function generateUrlEntry($data)
    {
        $entry = '  <url>' . PHP_EOL;
        $entry .= '    <loc>' . url($data['loc']) . '</loc>' . PHP_EOL;

        if (isset($data['lastmod'])) {
            $entry .= '    <lastmod>' . $data['lastmod'] . '</lastmod>' . PHP_EOL;
        }

        $entry .= '    <changefreq>' . ($data['changefreq'] ?? 'monthly') . '</changefreq>' . PHP_EOL;
        $entry .= '    <priority>' . ($data['priority'] ?? '0.5') . '</priority>' . PHP_EOL;
        $entry .= '  </url>' . PHP_EOL;

        return $entry;
    }
}
