<x-filament-widgets::widget>
    <x-filament::section heading="إجراءات سريعة">
        <div class="flex flex-wrap gap-3">
            <x-filament::button tag="a" href="{{ \App\Filament\Resources\ProjectResource::getUrl('create') }}">إضافة مشروع</x-filament::button>
            <x-filament::button tag="a" href="{{ \App\Filament\Resources\ServiceResource::getUrl('create') }}" color="gray">إضافة خدمة</x-filament::button>
            <x-filament::button tag="a" href="{{ \App\Filament\Resources\ProjectRequestResource::getUrl('index') }}" color="warning">طلبات المشاريع</x-filament::button>
            <x-filament::button tag="a" href="{{ \App\Filament\Pages\ManageSettings::getUrl() }}" color="success">الإعدادات</x-filament::button>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>