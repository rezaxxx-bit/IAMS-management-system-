<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssetCategory;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        // Kita hitung juga ada berapa aset di dalam kategori ini
        $categories = AssetCategory::withCount('assets')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:asset_categories,code',
        ]);

        AssetCategory::create($validated);
        return redirect()->route('admin.categories.index')->with('success', 'Kategori baru berhasil ditambah!');
    }

    public function edit(AssetCategory $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, AssetCategory $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:asset_categories,code,' . $category->id,
        ]);

        $category->update($validated);
        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diubah!');
    }

    public function destroy(AssetCategory $category)
    {
        // CEK: Jika masih ada aset, jangan boleh dihapus
        if ($category->assets()->count() > 0) {
            return redirect()->back()->with('error', 'Gagal hapus! Masih ada ' . $category->assets()->count() . ' barang di kategori ini.');
        }

        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil dihapus!');
    }
}