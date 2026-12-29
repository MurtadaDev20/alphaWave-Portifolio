<?php

namespace App\Livewire;

use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Technology;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class ProjectList extends Component
{
    use WithPagination;

    public string $search = '';

    public string $category = '';

    public string $technology = '';

    public string $status = '';

    public string $sort = 'latest';

    protected array $queryString = [
        'search' => ['except' => ''],
        'category' => ['except' => ''],
        'technology' => ['except' => ''],
        'status' => ['except' => ''],
        'sort' => ['except' => 'latest'],
    ];

    public function updating(string $property): void
    {
        if (in_array($property, ['search', 'category', 'technology', 'status', 'sort'], true)) {
            $this->resetPage();
        }
    }

    public function render(): View
    {
        $search = addcslashes(mb_substr(trim($this->search), 0, 100), '%_\\');
        $sort = in_array($this->sort, ['latest', 'featured', 'name', 'oldest'], true) ? $this->sort : 'latest';

        $projects = Project::query()
            ->with(['category', 'technologies', 'images'])
            ->published()
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('name', 'like', '%'.$search.'%')
                    ->orWhere('short_description', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%');
            }))
            ->when($this->category !== '', fn ($query) => $query->whereHas('category', fn ($query) => $query->where('slug', $this->category)))
            ->when($this->technology !== '', fn ($query) => $query->whereHas('technologies', fn ($query) => $query->where('slug', $this->technology)))
            ->when($this->status !== '', fn ($query) => $query->where('status', $this->status))
            ->when($sort === 'featured', fn ($query) => $query->orderByDesc('is_featured')->orderBy('sort_order'))
            ->when($sort === 'name', fn ($query) => $query->orderBy('name'))
            ->when($sort === 'oldest', fn ($query) => $query->oldest())
            ->when($sort === 'latest', fn ($query) => $query->latest())
            ->paginate(9);

        return view('livewire.project-list', [
            'projects' => $projects,
            'categories' => ProjectCategory::query()->published()->ordered()->get(),
            'technologies' => Technology::query()->published()->ordered()->get(),
            'statuses' => Project::STATUSES,
        ]);
    }
}
