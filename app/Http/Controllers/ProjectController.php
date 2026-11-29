<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $search  = trim((string) $request->input('search', ''));
        $status  = (string) $request->input('status', '');
        $perPage = (int) $request->input('per_page', 10);

        if (!in_array($perPage, [5, 10, 25])) {
            $perPage = 10;
        }

        $projects = Project::with(['category', 'technologies'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%')
                      ->orWhere('description', 'like', '%' . $search . '%');
                });
            })
            ->when(in_array($status, ['published', 'draft']), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('projects.index', compact('projects', 'search', 'status', 'perPage'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $technologies = Technology::orderBy('name')->get();

        return view('projects.create', compact('categories', 'technologies'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title'             => 'required|string|min:5|max:255|unique:projects,title',
            'short_description' => 'nullable|string|max:255',
            'description'       => 'required|string|min:10',
            'status'            => 'required|in:draft,published',
            'category_id'       => 'nullable|exists:categories,id',
            'project_date'      => 'nullable|date',
            'is_featured'       => 'nullable|boolean',
            'project_url'       => 'nullable|url|max:255',
            'repository_url'    => 'nullable|url|max:255',
            'technologies'      => 'nullable|array',
            'technologies.*'    => 'exists:technologies,id',
            'thumbnail'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
                                 . '|dimensions:min_width=400,min_height=300',
        ]);

        $validatedData['slug'] = Str::slug($validatedData['title']);
        $validatedData['is_featured'] = $request->boolean('is_featured');

        $technologyIds = $validatedData['technologies'] ?? [];
        unset($validatedData['technologies']);

        if ($request->hasFile('thumbnail')) {
            $validatedData['thumbnail'] = $request->file('thumbnail')
                ->store('projects/thumbnails', 'public');
        }

        $project = Project::create($validatedData);
        $project->technologies()->attach($technologyIds);

        Cache::forget('portfolio.featured');

        return redirect()->route('projects.index')
                         ->with('success', 'Project berhasil ditambahkan.');
    }

    public function show($id)
    {
        $project = Project::with(['category', 'images'])->findOrFail($id);
        return view('projects.show', compact('project'));
    }

    public function edit(string $id)
    {
        $project = Project::findOrFail($id);
        $categories = Category::orderBy('name')->get();
        $technologies = Technology::orderBy('name')->get();

        return view('projects.edit', compact('project', 'categories', 'technologies'));
    }

    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'title'             => 'required|string|min:5|max:255|unique:projects,title,' . $id,
            'short_description' => 'nullable|string|max:255',
            'description'       => 'required|string|min:10',
            'status'            => 'required|in:draft,published',
            'category_id'       => 'nullable|exists:categories,id',
            'project_date'      => 'nullable|date',
            'is_featured'       => 'nullable|boolean',
            'project_url'       => 'nullable|url|max:255',
            'repository_url'    => 'nullable|url|max:255',
            'technologies'      => 'nullable|array',
            'technologies.*'    => 'exists:technologies,id',
            'thumbnail'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
                                 . '|dimensions:min_width=400,min_height=300',
        ]);

        $project = Project::findOrFail($id);

        $validatedData['slug'] = Str::slug($validatedData['title']);
        $validatedData['is_featured'] = $request->boolean('is_featured');

        $technologyIds = $validatedData['technologies'] ?? [];
        unset($validatedData['technologies']);

        if ($request->hasFile('thumbnail')) {
            if ($project->thumbnail) {
                Storage::disk('public')->delete($project->thumbnail);
            }
            $validatedData['thumbnail'] = $request->file('thumbnail')
                ->store('projects/thumbnails', 'public');
        }

        $project->update($validatedData);
        $project->technologies()->sync($technologyIds);

        Cache::forget('portfolio.featured');

        return redirect()->route('projects.index')
                         ->with('success', 'Project berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

        Cache::forget('portfolio.featured');

        return redirect()->route('projects.index')
                         ->with('success', 'Project berhasil dipindahkan ke sampah.');
    }

    public function trash()
    {
        $trashedProjects = Project::onlyTrashed()->latest()->get();
        return view('projects.trash', compact('trashedProjects'));
    }

    public function restore(string $id)
    {
        $project = Project::withTrashed()->findOrFail($id);
        $project->restore();

        Cache::forget('portfolio.featured');

        return redirect()->route('projects.trash')
                         ->with('success', 'Project berhasil dipulihkan.');
    }

    public function forceDelete(string $id)
    {
        $project = Project::withTrashed()->with('images')->findOrFail($id);

        if ($project->thumbnail) {
            Storage::disk('public')->delete($project->thumbnail);
        }
        foreach ($project->images as $image) {
            Storage::disk('public')->delete($image->image);
        }

        $project->forceDelete();

        Cache::forget('portfolio.featured');

        return redirect()->route('projects.trash')
                         ->with('success', 'Project berhasil dihapus secara permanen.');
    }
}