<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectPublicController extends Controller
{
    /**
     * Display a listing of published projects on the public site.
     */
    public function index(Request $request): View
    {
        $query = Project::published();

        // Optional filter by category
        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        // Optional search
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('role', 'like', "%{$search}%");
            });
        }

        $projects = $query->ordered()->paginate(9)->withQueryString();
        $categories = Project::published()->distinct()->pluck('category')->filter()->values();

        return view('projects.index', compact('projects', 'categories'));
    }

    /**
     * Display the specified project details page on the public site.
     */
    public function show(Project $project): View
    {
        // Strictly prevent viewing draft projects on public route
        if (! $project->isPublished()) {
            abort(404, 'Project not found or not published yet.');
        }

        $project->load('galleries');

        // Fetch up to 3 related published projects
        $relatedProjects = Project::published()
            ->where('id', '!=', $project->id)
            ->where('category', $project->category)
            ->ordered()
            ->take(3)
            ->get();

        if ($relatedProjects->count() < 3) {
            $additional = Project::published()
                ->where('id', '!=', $project->id)
                ->whereNotIn('id', $relatedProjects->pluck('id'))
                ->ordered()
                ->take(3 - $relatedProjects->count())
                ->get();
            $relatedProjects = $relatedProjects->merge($additional);
        }

        return view('projects.show', compact('project', 'relatedProjects'));
    }
}
