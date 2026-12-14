<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Gestion des catégories de cours (CU6).
 */
class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::withCount('courses')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            'description' => ['nullable', 'string'],
        ], [], ['name' => 'nom']);

        Category::create($data);

        return back()->with('success', 'Catégorie ajoutée.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string'],
        ], [], ['name' => 'nom']);

        $category->update($data);

        return back()->with('success', 'Catégorie modifiée.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        // Les cours de cette catégorie passent en « sans catégorie » (clé étrangère nullOnDelete)
        $category->delete();

        return back()->with('success', 'Catégorie supprimée.');
    }
}
