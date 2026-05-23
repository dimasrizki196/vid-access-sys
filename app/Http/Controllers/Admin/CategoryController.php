<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(['name' => 'required|unique:categories,name']);
        Category::create(['name' => $request->name]);
        return back()->with('success', 'Kategori berhasil ditambah!');
    }

    public function update(Request $request, Category $category)
    {
        $request->validate(['name' => 'required|unique:categories,name,' . $category->id]);
        $category->update(['name' => $request->name]);
        return back()->with('success', 'Kategori diupdate!');
    }

    public function destroy(Category $category)
    {
        if ($category->videos()->count() > 0) {
            return back()->with('error', 'Kategori gagal dihapus karena masih digunakan oleh video.');
        }

        $category->delete();
        return back()->with('success', 'Kategori dihapus!');
    }
}
