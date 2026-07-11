<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Service;
use App\Models\System;
use App\Models\TeamMember;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('about', [
            'page' => Page::query()->where('slug', 'about')->first(),
            'teamMembers' => TeamMember::query()->published()->ordered()->get(),
            'aboutSection' => PageSection::query()->where('key', 'about')->visible()->first(),
            'whyUsSection' => PageSection::query()->where('key', 'why_us')->visible()->first(),
        ]);
    }

    public function services(): View
    {
        return view('services', [
            'services' => Service::query()->published()->ordered()->get(),
        ]);
    }

    public function systems(): View
    {
        return view('systems', [
            'systems' => System::query()->published()->ordered()->get(),
        ]);
    }

    public function process(): View
    {
        return view('process', [
            'section' => PageSection::query()->where('key', 'process')->visible()->first(),
        ]);
    }

    public function faqs(): View
    {
        return view('faqs', [
            'faqs' => Faq::query()->published()->ordered()->get(),
        ]);
    }

    public function privacy(): View
    {
        return view('privacy', [
            'page' => Page::query()->where('slug', 'privacy')->first(),
        ]);
    }

    public function terms(): View
    {
        return view('terms', [
            'page' => Page::query()->where('slug', 'terms')->first(),
        ]);
    }
}
