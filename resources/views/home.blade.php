@extends('layouts.app')

@section('title', 'Home - Portfolio')

@section('content')
    {{-- Hero --}}
    <x-card flush class="p-8 md:p-12 mb-10">
        <p class="text-sm font-semibold text-blue-600 mb-2">Portfolio</p>
        <h1 class="text-4xl font-bold text-gray-900">Selamat Datang di Portofolio Saya</h1>
        <p class="text-gray-600 mt-3 max-w-2xl">Ini adalah halaman utama dari website portofolio saya.</p>

        <div class="flex flex-wrap gap-3 mt-6">
            <a href="{{ route('portfolio.projects') }}" class="btn btn-primary">Lihat Proyek</a>
            <a href="{{ route('contact') }}" class="btn btn-secondary">Hubungi Saya</a>
        </div>
    </x-card>

    {{-- Proyek unggulan --}}
    @if ($featured->isNotEmpty())
        <section class="mb-10">
            <div class="flex items-end justify-between mb-4">
                <h2 class="text-xl font-bold text-gray-900">Proyek Unggulan</h2>
                <a href="{{ route('portfolio.projects') }}" class="text-sm font-medium text-blue-600 hover:underline">
                    Lihat semua &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($featured as $project)
                    @include('partials.project-card', ['project' => $project])
                @endforeach
            </div>
        </section>
    @endif

    {{-- Skill --}}
    @if ($skills->isNotEmpty())
        <section>
            <h2 class="text-xl font-bold text-gray-900 mb-4">Skill</h2>
            <x-card>
                <div class="flex flex-wrap gap-2">
                    @foreach ($skills as $skill)
                        <span class="bg-slate-100 text-slate-800 text-sm font-medium px-3 py-1 rounded-lg border border-slate-200">
                            {{ $skill->name }}
                        </span>
                    @endforeach
                </div>
            </x-card>
        </section>
    @endif
@endsection