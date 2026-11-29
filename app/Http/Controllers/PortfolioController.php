<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class PortfolioController extends Controller
{
    public function home()
    {
        $featured = Cache::remember('portfolio.featured', 1800, fn () =>
            Project::with('category')
                ->where('status', 'published')
                ->where('is_featured', true)
                ->latest()
                ->take(6)
                ->get()
        );

        $skills = Cache::remember('portfolio.skills', 3600, fn () =>
            Skill::orderBy('name')->get()
        );

        return view('home', compact('featured', 'skills'));
    }

    public function about()
    {
        $experiences = Cache::remember('portfolio.experiences', 3600, function () {
            if (class_exists(\App\Models\Experience::class) && Schema::hasTable('experiences')) {
                return \App\Models\Experience::latest()->get();
            }

            return collect([
                (object) ['role' => 'Full-Stack Web Developer', 'company' => 'Freelance / Academic Projects', 'period' => '2024 - Sekarang'],
                (object) ['role' => 'Assistant Praktikum Pemrograman Web', 'company' => 'Sekolah Vokasi UGM', 'period' => '2025 - 2026'],
            ]);
        });

        return view('about', compact('experiences'));
    }

    public function education()
    {
        $educations = Cache::remember('portfolio.educations', 3600, function () {
            if (class_exists(\App\Models\Education::class) && Schema::hasTable('educations')) {
                return \App\Models\Education::latest()->get();
            }

            return collect([
                (object) ['institution' => 'Universitas Gadjah Mada', 'degree' => 'D4 Teknologi Rekayasa Perangkat Lunak', 'period' => '2024 - Sekarang'],
            ]);
        });

        return view('education', compact('educations'));
    }

    public function projects(Request $request)
    {
        $query = Project::with(['category', 'technologies'])
            ->where('status', 'published')
            ->when($request->search, fn ($q, $s) =>
                $q->where(fn ($w) => $w->where('title', 'like', "%{$s}%")
                    ->orWhere('short_description', 'like', "%{$s}%")
                    ->orWhere('description', 'like', "%{$s}%")))
            ->when($request->category, fn ($q, $c) =>
                $q->whereHas('category', fn ($w) => $w->where('slug', $c)))
            ->when($request->technology, fn ($q, $t) =>
                $q->whereHas('technologies', fn ($w) => $w->where('slug', $t)));

        switch ($request->query('sort')) {
            case 'terlama':
                $query->oldest();
                break;
            case 'az':
            case 'judul':
                $query->orderBy('title');
                break;
            case 'tanggal':
                $query->orderByDesc('project_date');
                break;
            default:
                $query->latest();
        }

        $projects = $query->paginate(9)->withQueryString();
        $categories = Cache::remember('portfolio.categories', 3600, fn () =>
            Category::orderBy('name')->get()
        );
        $technologies = Technology::orderBy('name')->get();

        return view('projects', compact('projects', 'categories', 'technologies'));
    }

    public function show(Project $project)
    {
        abort_if($project->status !== 'published', 404);

        $project->load('category', 'technologies', 'images');

        return view('portofolio.project', compact('project'));
    }
}