<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Service;
use App\Models\SocialLink;
use App\Models\System;
use Illuminate\Http\Response;

/**
 * The site in one short Markdown page (llms.txt), read by AI assistants.
 * Everything comes from the control panel, so it never disagrees with the pages.
 */
class LlmsController extends Controller
{
    public function __invoke(string $type = 'text/plain'): Response
    {
        $out = ['# '.setting('general.company_name_en', 'ALPHA WAVE TECH').' ('.setting('general.company_name_ar', 'ألفا ويف تك').')', ''];
        $out[] = '> '.plain_text(setting('seo.seo_description', __('messages.seo.description')));
        $out[] = '';
        $out[] = plain_text(setting('general.about_long') ?: setting('general.about_short'));

        $this->section($out, 'الصفحات', [
            $this->link('الخدمات', 'services', 'كل الخدمات التي نقدمها'),
            $this->link('الأنظمة', 'systems', 'أنواع الأنظمة التي نبنيها'),
            $this->link('المشاريع', 'projects.index', 'أمثلة على الأنظمة التي نبنيها'),
            $this->link('الاستضافة والسيرفرات', 'hosting', 'طلب استضافة أو إدارة سيرفر'),
            $this->link('مراحل العمل', 'process', 'كيف نشتغل من الفكرة إلى التشغيل'),
            $this->link('الأسئلة الشائعة', 'faqs', 'التكلفة والمدة والدعم'),
            $this->link('من نحن', 'about', 'تعريف بالشركة'),
            $this->link('اطلب مشروعك', 'request-project', 'نموذج طلب مشروع جديد'),
            $this->link('تواصل معنا', 'contact', 'طرق التواصل'),
        ]);

        $this->section($out, 'الخدمات', Service::query()->published()->ordered()->get()
            ->map(fn (Service $service): string => '- '.plain_text($service->name).': '.plain_text($service->short_description))->all());

        $this->section($out, 'الأنظمة التي نبنيها', System::query()->published()->ordered()->pluck('name')
            ->map(fn (string $name): string => '- '.plain_text($name))->all());

        $this->section($out, 'أسئلة شائعة', Faq::query()->published()->ordered()->get()
            ->map(fn (Faq $faq): string => '- **'.plain_text($faq->question).'** '.plain_text($faq->answer))->all());

        $contact = array_filter([
            whatsapp_url() ? '- واتساب: '.strtok(whatsapp_url(), '?') : null,
            setting('contact.phone') ? '- الهاتف: '.setting('contact.phone') : null,
            setting('contact.email') ? '- البريد: '.setting('contact.email') : null,
            setting('contact.address') ? '- الموقع: '.plain_text(setting('contact.address')) : null,
        ]);
        foreach (SocialLink::query()->visible()->ordered()->get() as $social) {
            $contact[] = '- '.ucfirst($social->platform).': '.safe_url($social->url);
        }
        $this->section($out, 'التواصل', $contact);

        return response(implode("\n", $out)."\n")
            ->header('Content-Type', $type.'; charset=UTF-8')
            ->header('Vary', 'Accept');
    }

    /** @param array<int, string> $out */
    private function section(array &$out, string $title, array $lines): void
    {
        if ($lines) {
            array_push($out, '', '## '.$title, '', ...$lines);
        }
    }

    private function link(string $label, string $route, string $about): string
    {
        return '- ['.$label.']('.route($route).'): '.$about;
    }
}
