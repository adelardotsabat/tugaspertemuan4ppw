@extends('layouts.app')

@section('title', 'Education - Portfolio')

@section('content')
    <x-page-header title="Riwayat Pendidikan" subtitle="Perjalanan pendidikan saya." />

    <div class="space-y-4">
        <x-card>
            <h2 class="text-lg font-bold text-gray-900">Universitas Gadjah Mada</h2>
            <p class="text-sm text-gray-600 mt-1">Teknologi Rekayasa Perangkat Lunak</p>
        </x-card>

        <x-card>
            <h2 class="text-lg font-bold text-gray-900">MBI Amanatul Ummah</h2>
            <p class="text-sm text-gray-600 mt-1">Lulusan</p>
        </x-card>
    </div>
@endsection