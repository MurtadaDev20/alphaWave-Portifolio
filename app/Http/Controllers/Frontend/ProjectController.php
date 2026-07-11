<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        return view('projects.index');
    }

    public function show(Project $project): View
    {
        abort_unless($project->is_published, 404);

        $project->increment('views_count');

        return view('projects.show', [
            'project' => $project->load(['category', 'features', 'technologies', 'links', 'images']),
            'relatedProjects' => Project::query()
                ->with('category')
                ->published()
                ->whereKeyNot($project->id)
                ->where('category_id', $project->category_id)
                ->ordered()
                ->limit(3)
                ->get(),
        ]);
    }
}
