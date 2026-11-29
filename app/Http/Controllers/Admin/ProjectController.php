<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProjectRequest;
use App\Http\Requests\Admin\UpdateProjectRequest;
use App\Models\Project;
use App\Models\ProjectGallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Display a listing of projects.
     */
    public function index(Request $request): View
    {
        $query = Project::query();

        // Search by project title, category, or role
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('role', 'like', "%{$search}%");
            });
        }

        // Filter by status (published / draft)
        if ($status = $request->input('status')) {
            if (in_array($status, ['published', 'draft'])) {
                $query->where('status', $status);
            }
        }

        // Filter by featured status
        if ($request->has('featured') && $request->input('featured') !== '' && $request->input('featured') !== null) {
            $query->where('featured', (bool) $request->input('featured'));
        }

        // Filter by category
        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        // Default ordering: sort_order asc, then created_at desc
        $projects = $query->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        // Summary counts for filter tabs
        $counts = [
            'all' => Project::count(),
            'published' => Project::where('status', 'published')->count(),
            'draft' => Project::where('status', 'draft')->count(),
            'featured' => Project::where('featured', true)->count(),
        ];

        // Unique categories for filter dropdown
        $categories = Project::distinct()->pluck('category')->filter()->values();

        return view('admin.projects.index', compact('projects', 'counts', 'categories'));
    }

    /**
     * Show the form for creating a new project.
     */
    public function create(): View
    {
        $categories = [
            'Web Application',
            'Mobile Application / Machine Learning',
            'Full-Stack Development',
            'UI/UX & Front-End',
            'E-Commerce Platform',
            'API & Backend Service',
        ];

        return view('admin.projects.create', compact('categories'));
    }

    /**
     * Store a newly created project in storage.
     */
    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        // Normalize technologies array
        $validated['technologies'] = $this->parseTechnologies($request->input('technologies'));

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('projects/thumbnails', 'public');
            $validated['thumbnail'] = $thumbnailPath;
        }

        // Remove gallery from project attributes before create
        unset($validated['gallery']);

        // Create the project
        $project = Project::create($validated);

        // Handle multiple gallery uploads
        if ($request->hasFile('gallery')) {
            $order = 0;
            foreach ($request->file('gallery') as $imageFile) {
                $galleryPath = $imageFile->store('projects/gallery', 'public');
                $project->galleries()->create([
                    'image_path' => $galleryPath,
                    'sort_order' => $order++,
                ]);
            }
        }

        return redirect()->route('admin.projects.index')
            ->with('success', "Project '{$project->title}' was successfully created!");
    }

    /**
     * Show the form for editing the specified project.
     */
    public function edit(Project $project): View
    {
        $project->load('galleries');

        $categories = [
            'Web Application',
            'Mobile Application / Machine Learning',
            'Full-Stack Development',
            'UI/UX & Front-End',
            'E-Commerce Platform',
            'API & Backend Service',
        ];

        return view('admin.projects.edit', compact('project', 'categories'));
    }

    /**
     * Update the specified project in storage.
     */
    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $validated = $request->validated();

        // Normalize technologies array
        $validated['technologies'] = $this->parseTechnologies($request->input('technologies'));

        // Handle thumbnail upload & replace old file
        if ($request->hasFile('thumbnail')) {
            if ($project->thumbnail && ! str_starts_with($project->thumbnail, 'http')) {
                Storage::disk('public')->delete($project->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('projects/thumbnails', 'public');
        }

        // Remove gallery from main project attributes
        unset($validated['gallery']);

        // Update project attributes
        $project->update($validated);

        // Handle additional gallery uploads
        if ($request->hasFile('gallery')) {
            $maxOrder = $project->galleries()->max('sort_order') ?? -1;
            foreach ($request->file('gallery') as $imageFile) {
                $galleryPath = $imageFile->store('projects/gallery', 'public');
                $project->galleries()->create([
                    'image_path' => $galleryPath,
                    'sort_order' => ++$maxOrder,
                ]);
            }
        }

        return redirect()->route('admin.projects.index')
            ->with('success', "Project '{$project->title}' was successfully updated!");
    }

    /**
     * Remove the specified project from storage.
     */
    public function destroy(Project $project): RedirectResponse
    {
        $title = $project->title;

        // Delete thumbnail file
        if ($project->thumbnail && ! str_starts_with($project->thumbnail, 'http')) {
            Storage::disk('public')->delete($project->thumbnail);
        }

        // Delete all gallery files
        foreach ($project->galleries as $gallery) {
            if ($gallery->image_path && ! str_starts_with($gallery->image_path, 'http')) {
                Storage::disk('public')->delete($gallery->image_path);
            }
            $gallery->delete();
        }

        // Delete project record
        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', "Project '{$title}' was successfully deleted.");
    }

    /**
     * Remove a single gallery image from a project.
     */
    public function destroyGallery(Project $project, ProjectGallery $gallery): RedirectResponse
    {
        if ($gallery->project_id === $project->id) {
            if ($gallery->image_path && ! str_starts_with($gallery->image_path, 'http')) {
                Storage::disk('public')->delete($gallery->image_path);
            }
            $gallery->delete();
        }

        return back()->with('success', 'Gallery image was removed.');
    }

    /**
     * Parse technologies into a clean array of strings.
     */
    protected function parseTechnologies(mixed $technologies): array
    {
        if (is_array($technologies)) {
            return array_values(array_filter(array_map('trim', $technologies)));
        }

        if (is_string($technologies)) {
            $items = explode(',', $technologies);
            return array_values(array_filter(array_map('trim', $items)));
        }

        return [];
    }
}
