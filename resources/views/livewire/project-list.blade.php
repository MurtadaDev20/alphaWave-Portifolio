<div>
    <div class="card-tech mb-8 grid gap-4 md:grid-cols-2 lg:grid-cols-5">
        <input wire:model.live.debounce.400ms="search" type="search" placeholder="ابحث في المشاريع" class="rounded-2xl border-brand-border bg-white/5 text-white placeholder:text-brand-muted focus:border-brand-primary focus:ring-brand-primary lg:col-span-2">
        <select wire:model.live="category" class="rounded-2xl border-brand-border bg-brand-card text-white focus:border-brand-primary focus:ring-brand-primary">
            <option value="">كل التصنيفات</option>
            @foreach ($categories as $categoryItem)
                <option value="{{ $categoryItem->slug }}">{{ $categoryItem->name }}</option>
            @endforeach
        </select>
        <select wire:model.live="technology" class="rounded-2xl border-brand-border bg-brand-card text-white focus:border-brand-primary focus:ring-brand-primary">
            <option value="">كل التقنيات</option>
            @foreach ($technologies as $technologyItem)
                <option value="{{ $technologyItem->slug }}">{{ $technologyItem->name }}</option>
            @endforeach
        </select>
        <select wire:model.live="sort" class="rounded-2xl border-brand-border bg-brand-card text-white focus:border-brand-primary focus:ring-brand-primary">
            <option value="latest">الأحدث</option>
            <option value="featured">المميزة أولاً</option>
            <option value="name">حسب الاسم</option>
            <option value="oldest">الأقدم</option>
        </select>
        <select wire:model.live="status" class="rounded-2xl border-brand-border bg-brand-card text-white focus:border-brand-primary focus:ring-brand-primary lg:col-span-5">
            <option value="">كل الحالات</option>
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}">{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div wire:loading.delay class="mb-6 grid gap-5 md:grid-cols-3">
        @foreach (range(1, 3) as $item)
            <div class="card-tech animate-pulse">
                <div class="h-36 rounded-2xl bg-white/10"></div>
                <div class="mt-5 h-5 rounded bg-white/10"></div>
                <div class="mt-3 h-4 rounded bg-white/10"></div>
            </div>
        @endforeach
    </div>

    <div wire:loading.delay.class="opacity-50" class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($projects as $project)
            <article class="card-tech flex h-full flex-col overflow-hidden">
                <div class="mb-5 flex h-44 items-center justify-center rounded-2xl border border-brand-border bg-[radial-gradient(circle_at_top,rgba(85,200,120,0.22),transparent_55%),#07150E] text-center">
                    <span class="px-6 text-xl font-bold text-brand-glow">{{ $project->name }}</span>
                </div>
                <div class="mb-3 flex flex-wrap gap-2">
                    @if ($project->category)
                        <span class="rounded-full bg-brand-primary/10 px-3 py-1 text-xs text-brand-glow">{{ $project->category->name }}</span>
                    @endif
                    @if ($project->is_featured)
                        <span class="rounded-full bg-white/10 px-3 py-1 text-xs text-white">مميز</span>
                    @endif
                </div>
                <h2 class="text-xl font-semibold text-white">{{ $project->name }}</h2>
                <p class="mt-3 flex-1 leading-8 text-brand-muted">{{ $project->short_description }}</p>
                <div class="mt-5 flex flex-wrap gap-2">
                    @foreach ($project->technologies->take(4) as $technology)
                        <span class="rounded-full border border-brand-border px-3 py-1 text-xs text-brand-muted">{{ $technology->name }}</span>
                    @endforeach
                </div>
                <a href="{{ route('projects.show', $project) }}" class="mt-6 inline-flex text-sm font-semibold text-brand-glow hover:text-brand-primary">
                    عرض التفاصيل
                </a>
            </article>
        @empty
            <div class="card-tech md:col-span-2 lg:col-span-3">
                <h2 class="text-xl font-semibold text-white">لا توجد مشاريع مطابقة</h2>
                <p class="mt-3 text-brand-muted">جرّب تغيير البحث أو الفلاتر الحالية.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-10">
        {{ $projects->links() }}
    </div>
</div>
