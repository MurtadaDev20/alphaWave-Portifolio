<?php

namespace App\Filament\Pages;

use App\Services\SettingsService;
use Database\Seeders\SettingsSeeder;
use Filament\Actions;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Arr;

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
                        Forms\Components\TextInput::make('company_name_ar')->label('اسم الشركة بالعربي')->required()->maxLength(100),
                        Forms\Components\TextInput::make('company_name_en')->label('اسم الشركة بالإنجليزي')->required()->maxLength(100),
                        Forms\Components\Textarea::make('about_short')->label('نبذة قصيرة (تظهر أسفل الموقع)')->maxLength(500),
                        Forms\Components\Textarea::make('about_long')->label('نبذة كاملة (صفحة من نحن)')->maxLength(3000),
                        Forms\Components\TextInput::make('copyright')->label('نص الحقوق')->maxLength(150),
                    ])->columns(2),
                    Forms\Components\Tabs\Tab::make('التواصل')->schema([
                        Forms\Components\TextInput::make('phone')->label('الهاتف')->maxLength(30),
                        Forms\Components\TextInput::make('whatsapp')->label('واتساب')->helperText('كل أزرار الواتساب بالموقع تستخدم هذا الرقم')->maxLength(30),
                        Forms\Components\TextInput::make('email')->label('البريد الإلكتروني')->email()->helperText('اتركه فارغاً حتى لا يظهر'),
                        Forms\Components\TextInput::make('address')->label('العنوان')->maxLength(200),
                        Forms\Components\TextInput::make('working_hours')->label('أوقات الدوام')->helperText('اتركه فارغاً حتى لا يظهر')->maxLength(200),
                    ])->columns(2),
                    Forms\Components\Tabs\Tab::make('محركات البحث')->schema([
                        Forms\Components\TextInput::make('seo_title')->label('عنوان SEO')->maxLength(150),
                        Forms\Components\Textarea::make('seo_description')->label('وصف SEO')->maxLength(300),
                        Forms\Components\TextInput::make('seo_keywords')->label('كلمات SEO')->maxLength(300),
                    ])->columns(2),
                    Forms\Components\Tabs\Tab::make('الألوان')->schema([
                        $this->color('primary_color', 'اللون الأساسي'),
                        $this->color('accent_color', 'اللون الفاتح (الروابط والأيقونات)'),
                        $this->color('secondary_color', 'لون الخلفية'),
                        $this->color('card_color', 'لون البطاقات'),
                    ])->columns(2),
                    Forms\Components\Tabs\Tab::make('الصيانة')->schema([
                        Forms\Components\Toggle::make('maintenance_enabled')->label('وضع الصيانة')->helperText('الزوار يشوفون صفحة صيانة، وأنت تبقى تشوف الموقع طالما مسجل دخول'),
                        Forms\Components\Textarea::make('maintenance_message')->label('رسالة الصيانة')->maxLength(500),
                    ]),
                ])->columnSpanFull(),
            ])
            ->statePath('data');
    }

    private function color(string $name, string $label): Forms\Components\ColorPicker
    {
        return Forms\Components\ColorPicker::make($name)->label($label)->required()->regex('/^#[0-9a-fA-F]{6}$/');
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
        abort_unless(static::canAccess(), 403);

        foreach ($this->form->getState() as $key => $value) {
            $settings->set($key, $value, $this->groupFor($key));
        }

        Notification::make()->title('تم حفظ الإعدادات')->success()->send();
    }

    public function resetDefaults(SettingsService $settings): void
    {
        abort_unless(static::canAccess(), 403);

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
        $values = array_merge(...array_values(SettingsSeeder::defaults()));

        return Arr::only($values, [
            'company_name_ar', 'company_name_en', 'about_short', 'about_long', 'copyright',
            'phone', 'whatsapp', 'email', 'address', 'working_hours',
            'seo_title', 'seo_description', 'seo_keywords',
            'primary_color', 'accent_color', 'secondary_color', 'card_color',
        ]) + ['maintenance_enabled' => false, 'maintenance_message' => null];
    }

    private function groupFor(string $key): string
    {
        return match (true) {
            str_starts_with($key, 'seo_') => 'seo',
            str_ends_with($key, '_color') => 'appearance',
            str_starts_with($key, 'maintenance_') => 'maintenance',
            in_array($key, ['phone', 'whatsapp', 'email', 'address', 'working_hours'], true) => 'contact',
            default => 'general',
        };
    }
}
