@extends('layouts.admin')

@section('title', 'Kategori')

@section('content')
<div class="max-w-3xl mx-auto py-8 px-4">
    <h2 class="text-2xl font-bold text-gray-800 mb-4">Kategori</h2>

    @if (session('success'))
        <div class="mb-4 rounded-lg bg-green-50 text-green-700 px-4 py-2 text-sm">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Jumlah Project</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr class="border-t">
                        <td class="px-4 py-3">{{ $category->name }}</td>
                        <td class="px-4 py-3">{{ $category->projects_count }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('categories.edit', $category) }}" class="text-blue-600 hover:underline">Edit</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection