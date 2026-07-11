<?php

namespace App\Filament\Pages;

use App\Services\SettingsService;
use Filament\Actions;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationGroup = 'الإعدادات';
    protected static ?string $navigationLabel = 'إعدادات الموقع';
    protected static ?string $title = 'إعدادات الموقع';
    protected static string $view = 'filament.pages.manage-settings';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage_settings') ?? false;
    }

    public function mount(SettingsService $settings): void
    {
        $this->form->fill($this->defaults($settings));
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Tabs::make('الإعدادات')->tabs([
                    Forms\Components\Tabs\Tab::make('عام')->schema([
                        Forms\Components\TextInput::make('site_name')->label('اسم الموقع'),
                        Forms\Components\TextInput::make('tagline')->label('الشعار النصي'),
                        Forms\Components\Textarea::make('description')->label('الوصف'),
                        Forms\Components\FileUpload::make('logo')->label('الشعار')->disk('public')->directory('settings')->image(),
                        Forms\Components\FileUpload::make('favicon')->label('الأيقونة')->disk('public')->directory('settings')->image(),
                    ])->columns(2),
                    Forms\Components\Tabs\Tab::make('التواصل')->schema([
                        Forms\Components\TextInput::make('email')->label('البريد الإلكتروني')->email(),
                        Forms\Components\TextInput::make('phone')->label('الهاتف'),
                        Forms\Components\TextInput::make('whatsapp')->label('واتساب'),
                        Forms\Components\Textarea::make('address')->label('العنوان'),
                        Forms\Components\TextInput::make('map_url')->label('رابط الخريطة')->url(),
                    ])->columns(2),
                    Forms\Components\Tabs\Tab::make('الشبكات الاجتماعية')->schema([
                        Forms\Components\KeyValue::make('social_links')->label('روابط التواصل')->keyLabel('المنصة')->valueLabel('الرابط'),
                    ]),
                    Forms\Components\Tabs\Tab::make('SEO والتحليلات')->schema([
                        Forms\Components\TextInput::make('seo_title')->label('عنوان SEO'),
                        Forms\Components\Textarea::make('seo_description')->label('وصف SEO'),
                        Forms\Components\TextInput::make('seo_keywords')->label('كلمات SEO'),
                        Forms\Components\TextInput::make('google_analytics_id')->label('Google Analytics'),
                        Forms\Components\TextInput::make('google_tag_manager_id')->label('Google Tag Manager'),
                    ])->columns(2),
                    Forms\Components\Tabs\Tab::make('البريد')->schema([
                        Forms\Components\TextInput::make('mail_from_name')->label('اسم المرسل'),
                        Forms\Components\TextInput::make('mail_from_address')->label('بريد المرسل')->email(),
                        Forms\Components\TextInput::make('sales_email')->label('بريد المبيعات')->email(),
                        Forms\Components\TextInput::make('support_email')->label('بريد الدعم')->email(),
                    ])->columns(2),
                    Forms\Components\Tabs\Tab::make('المظهر')->schema([
                        Forms\Components\ColorPicker::make('primary_color')->label('اللون الأساسي'),
                        Forms\Components\ColorPicker::make('secondary_color')->label('اللون الثانوي'),
                        Forms\Components\TextInput::make('font_family')->label('الخط'),
                        Forms\Components\TextInput::make('base_font_size')->label('حجم الخط الأساسي'),
                        Forms\Components\TextInput::make('container_width')->label('عرض الحاوية'),
                        Forms\Components\TextInput::make('border_radius')->label('استدارة الحواف'),
                        Forms\Components\Toggle::make('animations_enabled')->label('تفعيل الحركات'),
                        Forms\Components\Toggle::make('network_background_enabled')->label('خلفية الشبكة'),
                    ])->columns(2),
                    Forms\Components\Tabs\Tab::make('الصيانة')->schema([
                        Forms\Components\Toggle::make('maintenance_enabled')->label('وضع الصيانة'),
                        Forms\Components\Textarea::make('maintenance_message')->label('رسالة الصيانة'),
                    ]),
                ])->columnSpanFull(),
            ])
            ->statePath('data');
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('save')->label('حفظ الإعدادات')->action('save')->color('primary'),
            Actions\Action::make('reset')->label('إعادة الافتراضيات')->requiresConfirmation()->color('gray')->action('resetDefaults'),
        ];
    }

    public function save(SettingsService $settings): void
    {
        foreach ($this->form->getState() as $key => $value) {
            $settings->set($key, $value, $this->groupFor($key));
        }

        Notification::make()->title('تم حفظ الإعدادات')->success()->send();
    }

    public function resetDefaults(SettingsService $settings): void
    {
        foreach ($this->defaultValues() as $key => $value) {
            $settings->set($key, $value, $this->groupFor($key));
        }

        $this->form->fill($this->defaults($settings));
        Notification::make()->title('تمت إعادة الإعدادات الافتراضية')->success()->send();
    }

    private function defaults(SettingsService $settings): array
    {
        return collect($this->defaultValues())
            ->mapWithKeys(fn (mixed $default, string $key): array => [$key => $settings->get($key, $default)])
            ->all();
    }

    private function defaultValues(): array
    {
        return [
            'site_name' => 'ALPHAWAVE TECH',
            'tagline' => 'حلول رقمية متقدمة',
            'description' => null,
            'logo' => null,
            'favicon' => null,
            'email' => null,
            'phone' => null,
            'whatsapp' => null,
            'address' => null,
            'map_url' => null,
            'social_links' => [],
            'seo_title' => 'ALPHAWAVE TECH',
            'seo_description' => null,
            'seo_keywords' => null,
            'google_analytics_id' => null,
            'google_tag_manager_id' => null,
            'mail_from_name' => 'ALPHAWAVE TECH',
            'mail_from_address' => null,
            'sales_email' => null,
            'support_email' => null,
            'primary_color' => '#55C878',
            'secondary_color' => '#77E39A',
            'font_family' => 'IBM Plex Sans Arabic',
            'base_font_size' => '16px',
            'container_width' => '1200px',
            'border_radius' => '16px',
            'animations_enabled' => true,
            'network_background_enabled' => true,
            'maintenance_enabled' => false,
            'maintenance_message' => null,
        ];
    }

    private function groupFor(string $key): string
    {
        return match (true) {
            str_starts_with($key, 'mail_') || in_array($key, ['sales_email', 'support_email'], true) => 'mail',
            str_starts_with($key, 'seo_') || str_contains($key, 'analytics') || str_contains($key, 'tag_manager') => 'seo',
            in_array($key, ['primary_color', 'secondary_color', 'font_family', 'base_font_size', 'container_width', 'border_radius', 'animations_enabled', 'network_background_enabled'], true) => 'appearance',
            str_starts_with($key, 'maintenance_') => 'maintenance',
            in_array($key, ['email', 'phone', 'whatsapp', 'address', 'map_url'], true) => 'contact',
            $key === 'social_links' => 'social',
            default => 'general',
        };
    }
}