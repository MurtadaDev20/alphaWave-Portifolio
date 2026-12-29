<?php

use App\Models\PageSection;
use App\Models\Setting;
use App\Services\SettingsService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Brings an existing database in line with the new brand and access rules.
 * Every change targets the original sample value only, so anything edited from the panel is left alone.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->settings();
        $this->content();
        $this->sampleContent();
        $this->roles();

        Cache::forget(SettingsService::CACHE_KEY);
    }

    public function down(): void
    {
        // Sample data is not worth restoring.
    }

    private function settings(): void
    {
        $changes = [
            'company_name_en' => ['ALPHAWAVE TECH', 'ALPHA WAVE TECH'],
            'phone' => ['+966 50 000 0000', '0784 523 0250'],
            'whatsapp' => ['+966500000000', '+9647845230250'],
            'whatsapp_url' => ['https://wa.me/966500000000', 'https://wa.me/9647845230250'],
            'email' => ['hello@alphawave.tech', null],
            'address' => ['الرياض، المملكة العربية السعودية', 'العراق'],
            'working_hours' => ['الأحد - الخميس، 9 صباحاً - 6 مساءً', null],
            'primary_color' => ['#55C878', '#10C76A'],
            'accent_color' => ['#77E39A', '#7CF5B5'],
            'secondary_color' => ['#020D08', '#04120C'],
            'card_color' => ['#07150E', '#0B2017'],
        ];

        foreach ($changes as $key => [$old, $new]) {
            Setting::query()->where('key', $key)->where('value', $old)->update(['value' => $new]);
        }
    }

    private function content(): void
    {
        $columns = [
            'settings' => ['value'],
            'pages' => ['content', 'seo_title', 'seo_description'],
            'page_sections' => ['title', 'subtitle', 'content'],
            'faqs' => ['question', 'answer'],
            'projects' => ['description', 'seo_title', 'seo_description'],
            'services' => ['description', 'seo_title', 'seo_description'],
            'systems' => ['description', 'seo_title', 'seo_description'],
            'project_categories' => ['description', 'seo_title', 'seo_description'],
        ];

        foreach ($columns as $table => $names) {
            foreach (array_intersect($names, DB::getSchemaBuilder()->getColumnListing($table)) as $column) {
                DB::table($table)->where($column, 'like', '%ALPHAWAVE TECH%')
                    ->update([$column => DB::raw("REPLACE({$column}, 'ALPHAWAVE TECH', 'ALPHA WAVE TECH')")]);
            }
        }

        PageSection::query()->whereNotNull('buttons')->get()->each(function (PageSection $section): void {
            $buttons = collect($section->buttons)
                ->map(fn ($button) => is_array($button) && ($button['url'] ?? null) === 'https://wa.me/966500000000'
                    ? ['url' => 'https://wa.me/9647845230250'] + $button
                    : $button)
                ->all();

            if ($buttons !== $section->buttons) {
                $section->update(['buttons' => $buttons]);
            }
        });

        // "#" fails the URL rule, which blocked saving these projects from the panel.
        DB::table('projects')->where('demo_url', '#')->update(['demo_url' => null]);

        DB::table('social_links')->where('url', 'https://instagram.com/alphawavetech')
            ->update(['url' => 'https://www.instagram.com/alph.awave']);
        DB::table('social_links')->whereIn('url', [
            'https://x.com/alphawavetech',
            'https://linkedin.com/company/alphawavetech',
            'https://facebook.com/alphawavetech',
            'https://youtube.com/@alphawavetech',
        ])->update(['is_visible' => false]);
    }

    /** Invented clients, staff and numbers are hidden, not deleted. */
    private function sampleContent(): void
    {
        foreach (['شركة مدار الأعمال', 'مؤسسة أفق التشغيل', 'مجموعة نمو الرقمية', 'شركة روافد الحلول', 'منصة بداية للتجارة'] as $company) {
            DB::table('testimonials')->where('company', $company)->where('client_name', 'ممثل '.$company)->update(['is_published' => false]);
        }

        DB::table('team_members')->whereIn('name', ['أحمد السالم', 'ليان الحربي', 'مازن العتيبي', 'نورة القحطاني'])
            ->whereNull('photo')->update(['is_published' => false]);

        foreach (['completed_projects' => 48, 'clients' => 35, 'developed_systems' => 34, 'experience_years' => 7, 'client_satisfaction' => 98] as $key => $value) {
            DB::table('counters')->where('key', $key)->where('value', $value)->update(['is_visible' => false]);
        }
    }

    /** Editors and viewers could open customer requests and staff accounts. */
    private function roles(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        Role::query()->whereIn('name', ['editor', 'viewer'])->with('permissions')->get()->each(function (Role $role): void {
            $role->permissions
                ->filter(fn ($permission) => preg_match('/ (project_request|contact_message|hosting_request|subscriber|user)$/', $permission->name))
                ->each(fn ($permission) => $role->revokePermissionTo($permission));
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
