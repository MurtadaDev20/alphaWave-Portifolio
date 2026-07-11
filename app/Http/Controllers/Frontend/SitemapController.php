<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Project;
use App\Models\Service;
use App\Models\System;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect()
            ->merge($this->staticUrls())
            ->merge($this->projectUrls())
            ->merge($this->contentCollectionUrl(Service::class, 'services'))
            ->merge($this->contentCollectionUrl(System::class, 'systems'))
            ->merge($this->pageUrls())
            ->unique('loc')
            ->values();

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    private function staticUrls(): Collection
    {
        return collect([
            ['route' => 'home', 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['route' => 'about', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['route' => 'services', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['route' => 'systems', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['route' => 'projects.index', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['route' => 'hosting', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['route' => 'process', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['route' => 'faqs', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['route' => 'contact', 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['route' => 'request-project', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['route' => 'privacy', 'priority' => '0.3', 'changefreq' => 'yearly'],
            ['route' => 'terms', 'priority' => '0.3', 'changefreq' => 'yearly'],
        ])->map(fn (array $item): array => [
            'loc' => route($item['route']),
            'lastmod' => now()->toAtomString(),
            'changefreq' => $item['changefreq'],
            'priority' => $item['priority'],
        ]);
    }

    private function projectUrls(): Collection
    {
        return Project::query()
            ->published()
            ->latest('updated_at')
            ->get(['id', 'slug', 'updated_at'])
            ->map(fn (Project $project): array => [
                'loc' => route('projects.show', $project),
                'lastmod' => $project->updated_at?->toAtomString() ?? now()->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.8',
            ]);
    }

    /**
     * Services and systems currently live on listing pages; expose those pages
     * with the freshest content date instead of publishing unreachable URLs.
     */
    private function contentCollectionUrl(string $model, string $route): Collection
    {
        $latestItem = $model::query()
            ->published()
            ->latest('updated_at')
            ->first(['updated_at']);

        if (! $latestItem) {
            return collect();
        }

        return collect([[
            'loc' => route($route),
            'lastmod' => $latestItem->updated_at?->toAtomString() ?? now()->toAtomString(),
            'changefreq' => 'weekly',
            'priority' => '0.9',
        ]]);
    }

    private function pageUrls(): Collection
    {
        $pageRoutes = [
            'about' => 'about',
            'privacy' => 'privacy',
            'terms' => 'terms',
        ];

        return Page::query()
            ->published()
            ->where(function ($query) use ($pageRoutes): void {
                foreach (array_keys($pageRoutes) as $slug) {
                    $query->orWhere('slug', $slug);
                }
            })
            ->latest('updated_at')
            ->get(['slug', 'updated_at'])
            ->map(fn (Page $page): array => [
                'loc' => route($pageRoutes[$page->slug]),
                'lastmod' => $page->updated_at?->toAtomString() ?? now()->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ]);
    }
}
