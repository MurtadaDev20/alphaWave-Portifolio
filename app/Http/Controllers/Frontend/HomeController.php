<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Counter;
use App\Models\Faq;
use App\Models\PageSection;
use App\Models\Project;
use App\Models\Service;
use App\Models\System;
use App\Models\Technology;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class HomeController extends Controller
{
    public function __invoke(Request $request): Response
    {
        // Assistants that ask for Markdown get the short text version of the site.
        if (str_contains((string) $request->header('Accept'), 'text/markdown')) {
            return app(LlmsController::class)('text/markdown');
        }

        return response()->view('home', [
            'sections' => PageSection::query()->whereNull('page_id')->visible()->ordered()->get()->keyBy('key'),
            'counters' => Counter::query()->visible()->ordered()->get(),
            'services' => Service::query()->published()->where('show_on_homepage', true)->ordered()->limit(6)->get(),
            'systems' => System::query()->published()->ordered()->limit(8)->get(),
            'projects' => Project::query()->with(['category', 'technologies', 'images'])->published()->where('is_featured', true)->ordered()->limit(6)->get(),
            'technologies' => Technology::query()->published()->ordered()->limit(18)->get(),
            'testimonials' => Testimonial::query()->published()->ordered()->limit(8)->get(),
            'faqs' => Faq::query()->published()->ordered()->limit(5)->get(),
        ])
            ->header('Vary', 'Accept')
            ->header('Link', '<'.route('llms').'>; rel="alternate"; type="text/markdown", <'.route('sitemap').'>; rel="sitemap"; type="application/xml"');
    }
}
