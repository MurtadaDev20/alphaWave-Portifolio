<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\Page;
use App\Models\Project;
use App\Models\ProjectRequest;
use App\Models\Service;
use App\Models\SocialLink;
use App\Models\Visitor;
use App\Services\SettingsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public static function pages(): array
    {
        return collect(['/', '/about', '/services', '/systems', '/projects', '/projects/inventory-system', '/hosting', '/process', '/faqs', '/contact', '/request-project', '/privacy', '/terms', '/sitemap.xml'])
            ->mapWithKeys(fn (string $path): array => [$path => [$path]])->all();
    }

    #[DataProvider('pages')]
    public function test_page_loads_with_security_headers_and_no_old_details(string $path): void
    {
        $this->get($path)->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Content-Security-Policy')
            ->assertDontSee('966500000000')->assertDontSee('+966')->assertDontSee('ALPHAWAVE TECH')->assertDontSee('الرياض');
    }

    public function test_home_page_keeps_its_own_title(): void
    {
        // Loop variables in a view reach the layout, so one named $title or $project would replace the page title.
        $this->get('/')->assertSee('<title>'.e(setting('seo.seo_title')).'</title>', false);
    }

    public function test_assistants_can_read_a_short_version_of_the_site(): void
    {
        $service = Service::query()->published()->ordered()->first();

        $this->get('/llms.txt')->assertOk()->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('# ALPHA WAVE TECH', false)->assertSee($service->name, false)->assertSee(route('faqs'), false)
            ->assertSee('https://wa.me/9647845230250', false)->assertDontSee('<', false);

        $this->get('/', ['Accept' => 'text/markdown'])->assertOk()
            ->assertHeader('Content-Type', 'text/markdown; charset=UTF-8')->assertSee('# ALPHA WAVE TECH', false);

        $home = $this->get('/')->assertSee('<!DOCTYPE html>', false)->assertHeader('Vary');
        $this->assertStringContainsString('/llms.txt', $home->headers->get('Link'));
    }

    public function test_structured_data_describes_what_each_page_shows(): void
    {
        $this->get('/')->assertSee('"@type":"Service"', false)->assertSee('"sameAs":["https://www.instagram.com/alph.awave"]', false);
        $this->get('/faqs')->assertSee('"@type":"FAQPage"', false);
        $this->get('/contact')->assertDontSee('"@type":"Service"', false)->assertDontSee('FAQPage', false);
    }

    public function test_admin_login_has_security_headers(): void
    {
        $this->get('/admin/login')->assertOk()->assertHeader('X-Frame-Options', 'SAMEORIGIN')->assertHeader('Content-Security-Policy');
    }

    public function test_number_saved_in_settings_reaches_every_whatsapp_link(): void
    {
        $this->get('/')->assertSee('https://wa.me/9647845230250');

        app(SettingsService::class)->set('whatsapp', '0770 111 2233', 'contact');

        $this->get('/')->assertSee('https://wa.me/9647701112233')->assertDontSee('9647845230250');
    }

    public function test_rich_text_is_formatted_but_scripts_are_removed(): void
    {
        Faq::query()->first()->update(['answer' => '<p>نص <strong>مهم</strong></p><script>alert(1)</script><img src=x onerror=alert(2)>']);

        $this->get('/faqs')->assertSee('<strong>مهم</strong>', false)->assertDontSee('alert(1)', false)->assertDontSee('onerror', false);
    }

    public function test_project_name_cannot_break_out_of_json_ld(): void
    {
        Project::query()->first()->update(['name' => '</script><script>alert(9)</script>']);

        $this->get('/projects/'.Project::query()->first()->slug)->assertOk()->assertDontSee('<script>alert(9)', false);
    }

    public function test_javascript_links_are_neutralised(): void
    {
        SocialLink::query()->first()->update(['url' => 'javascript:alert(1)']);

        $this->get('/')->assertDontSee('javascript:alert', false);
    }

    public function test_array_query_strings_do_not_crash_the_project_list(): void
    {
        $this->get('/projects?search[]=1&sort[]=x')->assertNotFound();
    }

    public function test_unpublished_projects_are_hidden(): void
    {
        $project = Project::query()->first();
        $project->update(['is_published' => false]);

        $this->get('/projects/'.$project->slug)->assertNotFound();
    }

    public function test_forms_store_valid_data(): void
    {
        $person = ['email' => 'a@example.com', 'phone' => '0784 000 0000', 'privacy_accepted' => '1'];

        $this->post('/contact', $person + ['name' => 'علي', 'subject' => 'سؤال', 'message' => 'رسالة تجريبية كافية'])->assertSessionHasNoErrors()->assertSessionHas('success');
        $this->post('/hosting', $person + ['full_name' => 'علي', 'service_type' => 'vps'])->assertSessionHasNoErrors()->assertSessionHas('success');
        $this->post('/request-project', $person + ['full_name' => 'علي', 'idea_description' => 'نظام مخزن لمحل مواد غذائية مع باركود', 'status' => 'completed', 'is_important' => '1'])->assertSessionHasNoErrors()->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', ['name' => 'علي', 'is_read' => false]);
        $this->assertDatabaseHas('hosting_requests', ['service_type' => 'vps']);
        // Fields the visitor is not allowed to set are ignored.
        $this->assertDatabaseHas('project_requests', ['full_name' => 'علي', 'status' => 'new', 'is_important' => false]);
    }

    public function test_project_request_opens_whatsapp_with_the_details(): void
    {
        $data = ['full_name' => 'علي & حسن', 'email' => 'a@example.com', 'phone' => '0784 000 0000', 'project_type' => 'system', 'has_domain' => '1', 'idea_description' => str_repeat('نظام مخزن ', 900), 'privacy_accepted' => '1'];

        $this->from('/request-project')->post('/request-project', $data)->assertRedirect('/request-project');

        $link = session('whatsapp_link');
        $text = rawurldecode(explode('?text=', $link)[1]);

        $this->assertStringStartsWith('https://wa.me/9647845230250?text=', $link);
        $this->assertLessThan(8000, strlen($link));
        $this->assertStringContainsString(ProjectRequest::query()->first()->reference_number, $text);
        $this->assertStringContainsString("الاسم: علي & حسن\n", $text);
        $this->assertStringContainsString('نوع المشروع: نظام مخصص', $text);
        $this->assertStringContainsString('متوفر عنده: دومين', $text);
        $this->assertStringNotContainsString('الميزانية', $text);

        $this->get('/request-project')->assertSee('فتح واتساب وإرسال الطلب');
        $this->get('/request-project')->assertDontSee('فتح واتساب وإرسال الطلب');
    }

    public function test_project_request_is_saved_when_no_whatsapp_number_is_set(): void
    {
        app(SettingsService::class)->set('whatsapp', '', 'contact');

        $this->post('/request-project', ['full_name' => 'علي', 'email' => 'a@example.com', 'phone' => '0784 000 0000', 'idea_description' => 'نظام مخزن لمحل مواد غذائية مع باركود', 'privacy_accepted' => '1'])
            ->assertSessionHas('success')->assertSessionMissing('whatsapp_link');
        $this->assertDatabaseCount('project_requests', 1);
    }

    public function test_forms_reject_bots_and_bad_input(): void
    {
        $this->post('/hosting', ['website' => 'spam', 'full_name' => 'x', 'email' => 'bad', 'phone' => '<script>', 'service_type' => 'other'])
            ->assertSessionHasErrors(['website', 'email', 'phone', 'service_type', 'privacy_accepted']);
        $this->assertDatabaseCount('hosting_requests', 0);
    }

    public function test_contact_form_is_rate_limited(): void
    {
        foreach (range(1, 5) as $attempt) {
            $this->post('/contact', []);
        }

        $this->post('/contact', [])->assertTooManyRequests();
    }

    public function test_visits_do_not_store_query_strings_or_session_ids(): void
    {
        $this->get('/about?token=secret')->assertOk();

        $visit = Visitor::query()->latest('id')->first();
        $this->assertStringNotContainsString('secret', $visit->page_url);
        $this->assertNotSame(session()->getId(), $visit->session_id);
    }

    public function test_maintenance_mode_closes_the_site_but_not_the_panel(): void
    {
        app(SettingsService::class)->set('maintenance_enabled', true, 'maintenance');

        $this->get('/')->assertStatus(503)->assertSee('الموقع تحت الصيانة');
        $this->get('/admin/login')->assertOk();
    }

    public function test_page_content_from_the_editor_is_shown(): void
    {
        Page::query()->where('slug', 'about')->update(['content' => '<p>نص جديد من اللوحة</p>']);

        $this->get('/about')->assertSee('<p>نص جديد من اللوحة</p>', false);
    }
}
