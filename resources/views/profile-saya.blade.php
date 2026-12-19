@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <x-page-header title="Profil Saya" subtitle="Informasi akun yang sedang login." />

    <x-card class="max-w-2xl">
        <dl class="space-y-4 text-sm text-gray-700">
            <div>
                <dt class="font-semibold text-gray-900">Nama</dt>
                <dd>{{ Auth::user()->name }}</dd>
            </div>
            <div>
                <dt class="font-semibold text-gray-900">Email</dt>
                <dd>{{ Auth::user()->email }}</dd>
            </div>
            <div>
                <dt class="font-semibold text-gray-900">Terdaftar sejak</dt>
                <dd>{{ Auth::user()->created_at->format('d M Y, H:i') }}</dd>
            </div>
        </dl>
    </x-card>
@endsection