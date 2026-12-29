@props(['project'])

<a href="{{ route('projects.show', $project) }}" class="group flex h-full flex-col overflow-hidden rounded-2xl border border-brand-border bg-brand-card transition-colors hover:border-brand-primary/60">
    <x-project-cover :project="$project" class="aspect-[16/9]" />
    <div class="flex flex-1 flex-col p-6">
        @if ($project->category)
            <p class="mb-2 text-sm text-brand-primary">{{ $project->category->name }}</p>
        @endif
        <h3 class="text-xl font-semibold text-brand-white">{{ $project->name }}</h3>
        <p class="mt-3 flex-1 leading-7 text-brand-muted">{{ $project->short_description }}</p>
        <span class="mt-5 font-semibold text-brand-glow group-hover:underline group-hover:underline-offset-8">عرض التفاصيل</span>
    </div>
</a>
