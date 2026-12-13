<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return view('categories.index', [
            'categories' => Category::withCount('items')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Category::create($request->validate(['name' => 'required|max:100|unique:categories']));

        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $category->update($request->validate([
            'name' => 'required|max:100|unique:categories,name,' . $category->id,
        ]));

        return redirect()->route('categories.index')->with('success', 'Kategori diubah.');
    }

    public function destroy(Category $category)
    {
        if ($category->items()->exists()) {
            return back()->with('error', 'Kategori masih dipakai koleksi.');
        }

        $category->delete();

        return back()->with('success', 'Kategori dihapus.');
    }
}
