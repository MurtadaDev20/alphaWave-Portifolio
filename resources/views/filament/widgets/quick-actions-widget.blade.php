<x-filament-widgets::widget>
    <x-filament::section heading="إجراءات سريعة">
        <div class="flex flex-wrap gap-3">
            @if (\App\Filament\Resources\ProjectResource::canCreate())
                <x-filament::button tag="a" href="{{ \App\Filament\Resources\ProjectResource::getUrl('create') }}">إضافة مشروع</x-filament::button>
            @endif
            @if (\App\Filament\Resources\ServiceResource::canCreate())
                <x-filament::button tag="a" href="{{ \App\Filament\Resources\ServiceResource::getUrl('create') }}" color="gray">إضافة خدمة</x-filament::button>
            @endif
            @if (\App\Filament\Resources\ProjectRequestResource::canViewAny())
                <x-filament::button tag="a" href="{{ \App\Filament\Resources\ProjectRequestResource::getUrl('index') }}" color="warning">طلبات المشاريع</x-filament::button>
            @endif
            @if (\App\Filament\Pages\ManageSettings::canAccess())
                <x-filament::button tag="a" href="{{ \App\Filament\Pages\ManageSettings::getUrl() }}" color="success">الإعدادات</x-filament::button>
            @endif
        </div>
    </x-filament::section>
</x-filament-widgets::widget>