@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <x-stat-card label="Projects" :value="$totalProjects" />
    <x-stat-card label="Categories" :value="$totalCategories" color="text-green-600" />
    <x-stat-card label="Technologies" :value="$totalTechnologies" color="text-purple-600" />
    <x-stat-card label="Skills" :value="$totalSkills" color="text-orange-600" />
</div>

{{-- Latihan Mandiri: card Published / Draft & Messages --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <x-stat-card label="Published" :value="$publishedProjects" color="text-green-600" />
    <x-stat-card label="Draft" :value="$draftProjects" color="text-yellow-600" />
    <x-stat-card label="Total Messages" :value="$totalMessages" color="text-blue-600" />
    <x-stat-card label="Unread Messages" :value="$unreadMessages" color="text-red-600" />
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 text-sm">
        {{ session('success') }}
    </div>
@endif

{{-- Latihan Mandiri Pertemuan 13: Widget Cache Status & Queue Monitor --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    {{-- Widget Status Cache --}}
    <div class="lg:col-span-2 bg-white rounded-lg shadow-sm border border-gray-100 p-5">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-lg font-semibold text-gray-800">Status Cache Aplikasi</h3>
            <form method="POST" action="{{ route('dashboard.cache.clear') }}">
                @csrf
                <button type="submit"
                    class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded-lg">
                    Bersihkan Semua Cache
                </button>
            </form>
        </div>

        <ul class="divide-y divide-gray-100 text-sm">
            @foreach ($cacheStatuses as $item)
                <li class="py-2.5 flex items-center justify-between">
                    <div>
                        <span class="font-medium text-gray-800">{{ $item['label'] }}</span>
                        <code class="ml-2 text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded">{{ $item['key'] }}</code>
                    </div>
                    <div class="flex items-center gap-3">
                        @if ($item['cached'])
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                Cached (HIT)
                            </span>
                            <form method="POST" action="{{ route('dashboard.cache.clear') }}">
                                @csrf
                                <input type="hidden" name="key" value="{{ $item['key'] }}">
                                <button type="submit" class="text-xs text-red-600 hover:underline font-medium">
                                    Forget
                                </button>
                            </form>
                        @else
                            <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-600">
                                Kosong (MISS)
                            </span>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    </div>

    {{-- Widget Queue Monitor --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-5 flex flex-col justify-between">
        <div>
            <h3 class="text-lg font-semibold text-gray-800 mb-3">Monitor Antrean (Queue)</h3>
            <div class="space-y-3">
                <div class="p-3.5 rounded-lg bg-amber-50 border border-amber-100 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase text-amber-700">Pending Jobs</p>
                        <p class="text-xs text-amber-600 mt-0.5">Menunggu diproses worker</p>
                    </div>
                    <span class="text-2xl font-bold text-amber-700">{{ $pendingJobs }}</span>
                </div>

                <div class="p-3.5 rounded-lg bg-red-50 border border-red-100 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase text-red-700">Failed Jobs</p>
                        <p class="text-xs text-red-600 mt-0.5">Gagal setelah batas percobaan</p>
                    </div>
                    <span class="text-2xl font-bold text-red-700">{{ $failedJobs }}</span>
                </div>
            </div>
        </div>
        <p class="text-xs text-gray-400 mt-4">
            Jalankan <code class="bg-gray-100 px-1 py-0.5 rounded">php artisan queue:work</code> untuk memproses antrean.
        </p>
    </div>
</div>

{{-- Latihan Mandiri: project per kategori (withCount) + skill teratas --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-5">
        <h3 class="text-lg font-semibold text-gray-800 mb-3">Project per Kategori</h3>
        <ul class="divide-y divide-gray-100 text-sm">
            @forelse($categoryStats as $category)
                <li class="flex justify-between py-2">
                    <span class="text-gray-700">{{ $category->name }}</span>
                    <span class="font-semibold text-gray-900">{{ $category->projects_count }}</span>
                </li>
            @empty
                <li class="py-2 text-gray-500">Belum ada kategori.</li>
            @endforelse
        </ul>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-5">
        <h3 class="text-lg font-semibold text-gray-800 mb-3">Skill Teratas</h3>
        <ul class="divide-y divide-gray-100 text-sm">
            @forelse($topSkills as $skill)
                <li class="flex justify-between items-center py-2">
                    <span class="text-gray-700">{{ $skill->name }}</span>
                    <a href="{{ route('skills.edit', $skill->id) }}"
                       class="text-amber-600 hover:text-amber-800 text-xs font-medium">Edit</a>
                </li>
            @empty
                <li class="py-2 text-gray-500">Belum ada skill.</li>
            @endforelse
        </ul>
    </div>
</div>

<h3 class="text-lg font-semibold text-gray-800 mb-3">5 Project Terbaru</h3>
<div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
            <tr>
                <th class="px-4 py-3">Judul</th>
                <th class="px-4 py-3">Kategori</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Dibuat</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($latestProjects as $project)
                <tr>
                    <td class="px-4 py-3 text-gray-800">{{ $project->title }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $project->category->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ ucfirst($project->status) }}</td>
                    <td class="px-4 py-3 text-gray-500">{{ $project->created_at->format('d M Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">Belum ada project.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection