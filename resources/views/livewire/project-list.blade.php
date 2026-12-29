<div>
    <div class="mb-10 grid max-w-2xl gap-3 sm:grid-cols-[1.4fr_1fr]">
        <input wire:model.live.debounce.400ms="search" aria-label="ابحث في المشاريع" type="search" placeholder="ابحث في المشاريع" class="field">
        <select wire:model.live="category" aria-label="التصنيف" class="field">
            <option value="">كل التصنيفات</option>
            @foreach ($categories as $categoryItem)
                <option value="{{ $categoryItem->slug }}">{{ $categoryItem->name }}</option>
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
