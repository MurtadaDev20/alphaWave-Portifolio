<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        // ?search[]=x would otherwise hit the typed Livewire properties and return a 500.
        abort_if(collect($request->query())->contains(fn ($value) => is_array($value)), 404);

        return view('projects.index');
    }

    public function show(Project $project): View
    {
        abort_unless($project->is_published, 404);

        $project->increment('views_count');

        return view('projects.show', [
            'project' => $project->load(['category', 'features', 'technologies', 'links', 'images']),
            'relatedProjects' => Project::query()
                ->with(['category', 'images'])
                ->published()
                ->whereKeyNot($project->id)
                ->where('category_id', $project->category_id)
                ->ordered()
                ->limit(3)
                ->get(),
        ]);
    }
}
