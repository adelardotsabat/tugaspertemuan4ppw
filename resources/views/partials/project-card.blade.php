<article class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden flex flex-col hover:shadow-md transition">
    @if ($project->thumbnail)
        <a href="{{ route('portfolio.show', $project) }}">
            <img src="{{ asset('storage/' . $project->thumbnail) }}"
                 alt="{{ $project->title }}"
                 class="w-full h-48 object-cover">
        </a>
    @else
        <a href="{{ route('portfolio.show', $project) }}"
           class="w-full h-48 bg-slate-100 flex items-center justify-center text-slate-400 text-sm">
            Tidak ada thumbnail
        </a>
    @endif

    <div class="p-5 flex-1 flex flex-col">
        <div class="flex flex-wrap items-center gap-2 mb-2">
            @if ($project->category)
                <span class="bg-blue-50 text-blue-700 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                    {{ $project->category->name }}
                </span>
            @endif

            @if ($project->is_featured)
                <span class="bg-amber-100 text-amber-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                    Featured
                </span>
            @endif
        </div>

        <h2 class="text-lg font-bold text-gray-900 mb-1">
            <a href="{{ route('portfolio.show', $project) }}" class="hover:text-blue-600 transition">
                {{ $project->title }}
            </a>
        </h2>

        @if ($project->project_date)
            <p class="text-xs text-gray-400 mb-2">
                {{ $project->project_date->format('d M Y') }}
            </p>
        @endif

        <p class="text-sm text-gray-600 mb-4 line-clamp-3 flex-1">
            {{ $project->short_description ?: \Illuminate\Support\Str::limit($project->description, 110) }}
        </p>

        {{-- Badge Technologies (di Home relasi ini tidak di-load, jadi dicek dulu) --}}
        @if ($project->relationLoaded('technologies') && $project->technologies->isNotEmpty())
            <div class="flex flex-wrap gap-1.5 pt-3 border-t border-gray-100">
                @foreach ($project->technologies as $tech)
                    <span class="bg-gray-100 text-gray-700 text-xs px-2 py-0.5 rounded">
                        {{ $tech->name }}
                    </span>
                @endforeach
            </div>
        @endif
    </div>
</article>