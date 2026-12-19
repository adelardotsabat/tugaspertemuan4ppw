@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
    <x-page-header title="Hubungi Saya" subtitle="Kirim pesan lewat formulir di bawah ini." />

    <x-card class="max-w-2xl">
        @if (session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg text-sm mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Nama</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" class="field">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" class="field">
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="subject" class="block text-sm font-semibold text-gray-700 mb-1">Subjek</label>
                <input type="text" name="subject" id="subject" value="{{ old('subject') }}" class="field">
                @error('subject')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="message" class="block text-sm font-semibold text-gray-700 mb-1">Pesan</label>
                <textarea name="message" id="message" rows="5" class="field">{{ old('message') }}</textarea>
                @error('message')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Kirim Pesan</button>
        </form>
    </x-card>
@endsection