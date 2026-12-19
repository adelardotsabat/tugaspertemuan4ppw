@extends('layouts.app')

@section('title', 'Portfolio Projects')

@section('content')
    <x-page-header title="Proyek Saya"
                   subtitle="Jelajahi daftar project berdasarkan kata kunci, kategori, teknologi, maupun urutan waktu." />

    {{-- Form Search, Filter & Sorting (method GET) --}}
    <form method="GET" action="{{ route('portfolio.projects') }}"
          class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
            {{-- Input Search --}}
            <div class="md:col-span-2">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari judul atau deskripsi project..."
                       class="field">
            </div>

            {{-- Filter Kategori --}}
            <div>
                <select name="category" class="field">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->slug }}" @selected(request('category') === $c->slug)>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Technology --}}
            <div>
                <select name="technology" class="field">
                    <option value="">Semua teknologi</option>
                    @foreach ($technologies as $t)
                        <option value="{{ $t->slug }}" @selected(request('technology') === $t->slug)>
                            {{ $t->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Sorting --}}
            <div>
                <select name="sort" class="field">
                    <option value="terbaru" @selected(request('sort', 'terbaru') === 'terbaru')>Terbaru</option>
                    <option value="terlama" @selected(request('sort') === 'terlama')>Terlama</option>
                    <option value="judul" @selected(request('sort') === 'judul')>Judul (A - Z)</option>
                    <option value="tanggal" @selected(request('sort') === 'tanggal')>Tanggal Project</option>
                </select>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 mt-4 pt-3 border-t border-gray-100">
            <p class="text-sm text-gray-600 font-medium">
                {{ $projects->total() }} hasil ditemukan
            </p>

            <div class="flex items-center gap-2">
                @if (request()->hasAny(['search', 'category', 'technology', 'sort']))
                    <a href="{{ route('portfolio.projects') }}" class="btn btn-secondary">Reset</a>
                @endif
                <button type="submit" class="btn btn-primary">Cari</button>
            </div>
        </div>
    </form>

    {{-- Grid Daftar Project --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($projects as $project)
            @include('partials.project-card', ['project' => $project])
        @empty
            <div class="col-span-full bg-white rounded-xl border border-gray-200 p-10 text-center text-gray-500">
                <p class="text-base font-medium">Tidak ada project yang cocok.</p>
                <p class="text-sm mt-1">Coba ubah kata kunci atau reset filter pencarian.</p>
            </div>
        @endforelse
    </div>

    {{-- Link Pagination (query string terjaga oleh withQueryString() di controller) --}}
    <div class="mt-8">
        {{ $projects->links() }}
    </div>
@endsection