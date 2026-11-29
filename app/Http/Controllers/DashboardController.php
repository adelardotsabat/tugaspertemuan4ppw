<?php

namespace App\Http\Controllers;

use App\Models\{Category, Contact, Project, Skill, Technology};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $cacheKeys = [
            'portfolio.featured'    => 'Featured Projects',
            'portfolio.categories'  => 'Categories',
            'portfolio.skills'      => 'Skills',
            'portfolio.experiences' => 'Experiences (Latihan 1)',
            'portfolio.educations'  => 'Educations (Latihan 1)',
        ];

        $cacheStatuses = [];
        foreach ($cacheKeys as $key => $label) {
            $cacheStatuses[] = [
                'key'    => $key,
                'label'  => $label,
                'cached' => Cache::has($key),
            ];
        }

        return view('dashboard', [
            'totalProjects'     => Project::count(),
            'totalCategories'   => Category::count(),
            'totalTechnologies' => Technology::count(),
            'totalSkills'       => Skill::count(),
            'latestProjects'    => Project::with('category')->latest()->take(5)->get(),

            'publishedProjects' => Project::published()->count(),
            'draftProjects'     => Project::where('status', 'draft')->count(),

            'totalMessages'     => Contact::count(),
            'unreadMessages'    => Contact::where('is_read', false)->count(),

            'categoryStats'     => Category::withCount('projects')
                                    ->orderByDesc('projects_count')
                                    ->orderBy('name')
                                    ->get(),

            'topSkills'         => Skill::latest()->take(5)->get(),

            'cacheStatuses'     => $cacheStatuses,
            'pendingJobs'       => DB::table('jobs')->count(),
            'failedJobs'        => DB::table('failed_jobs')->count(),
        ]);
    }

    public function clearCache(Request $request)
    {
        $allowedKeys = [
            'portfolio.featured',
            'portfolio.categories',
            'portfolio.skills',
            'portfolio.experiences',
            'portfolio.educations',
        ];

        $key = $request->input('key');

        if ($key && in_array($key, $allowedKeys, true)) {
            Cache::forget($key);
            return redirect()->route('dashboard')
                ->with('success', "Cache [{$key}] berhasil dibersihkan.");
        }

        foreach ($allowedKeys as $allowedKey) {
            Cache::forget($allowedKey);
        }

        return redirect()->route('dashboard')
            ->with('success', 'Seluruh cache portfolio berhasil dibersihkan.');
    }
}