<div>
    <div class="mb-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-6">
        <input wire:model.live.debounce.400ms="search" aria-label="ابحث في المشاريع" type="search" placeholder="ابحث في المشاريع" class="field lg:col-span-2">
        <select wire:model.live="category" aria-label="التصنيف" class="field">
            <option value="">كل التصنيفات</option>
            @foreach ($categories as $categoryItem)
                <option value="{{ $categoryItem->slug }}">{{ $categoryItem->name }}</option>
            @endforeach
        </select>
        <select wire:model.live="technology" aria-label="التقنية" class="field">
            <option value="">كل التقنيات</option>
            @foreach ($technologies as $technologyItem)
                <option value="{{ $technologyItem->slug }}">{{ $technologyItem->name }}</option>
            @endforeach
        </select>
        <select wire:model.live="sort" aria-label="الترتيب" class="field">
            <option value="latest">الأحدث</option>
            <option value="featured">المميزة أولاً</option>
            <option value="name">حسب الاسم</option>
            <option value="oldest">الأقدم</option>
        </select>
        <select wire:model.live="status" aria-label="الحالة" class="field">
            <option value="">كل الحالات</option>
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}">{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div wire:loading.delay.class="opacity-50" class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($projects as $project)
            <x-project-card :project="$project" wire:key="project-{{ $project->id }}" />
        @empty
            <div class="card-tech md:col-span-2 lg:col-span-3">
                <h2 class="text-xl font-semibold text-brand-white">لا توجد مشاريع مطابقة</h2>
                <p class="mt-3 text-brand-muted">جرّب تغيير البحث أو الفلاتر الحالية.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-10">
        {{ $projects->links() }}
    </div>
</div>
