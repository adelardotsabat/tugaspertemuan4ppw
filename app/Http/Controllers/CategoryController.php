<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('projects')->orderBy('name')->get();

        return view('categories.index', compact('categories'));
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => [
                'required', 'string', 'min:2', 'max:255',
                Rule::unique('categories', 'name')->ignore($category->id),
            ],
        ]);

        // slug sengaja tidak diubah supaya URL filter ?category=slug tetap valid
        $category->update($validated);

        Cache::forget('portfolio.categories');

        return redirect()->route('categories.index')
                         ->with('success', 'Kategori berhasil diperbarui.');
    }
}