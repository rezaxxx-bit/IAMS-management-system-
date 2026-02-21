<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\Location;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index()
    {
        $assets = Asset::with(['category', 'location'])->latest()->get();
        return view('admin.assets.index', compact('assets'));
    }

    public function create()
    {
        $categories = AssetCategory::all();
        $locations = Location::all();
        return view('admin.assets.create', compact('categories', 'locations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_code'  => 'required|unique:assets,asset_code',
            'name'        => 'required',
            'category_id' => 'required',
            'location_id' => 'required',
            'status'      => 'required',
        ]);

        $validated['created_by'] = auth()->id(); 
        Asset::create($validated);

        return redirect()->route('admin.assets.index')
                         ->with('success', 'Hore! Aset berhasil disimpan.');
    }

    // --- BAGIAN YANG TADI KOSONG SUDAH SAYA ISI ---

    public function show(Asset $asset)
    {
        // Menampilkan halaman detail satu barang
        return view('admin.assets.show', compact('asset'));
    }

    public function edit(Asset $asset)
    {
        // Mengambil data pendukung untuk dropdown di halaman edit
        $categories = AssetCategory::all();
        $locations = Location::all();
        
        // Membuka form edit dengan membawa data barang yang lama
        return view('admin.assets.edit', compact('asset', 'categories', 'locations'));
    }

    public function update(Request $request, Asset $asset)
    {
        // Validasi data yang diubah
        $validated = $request->validate([
            'name'        => 'required',
            'category_id' => 'required',
            'location_id' => 'required',
            'status'      => 'required',
        ]);

        // Update data di database
        $asset->update($validated);

        return redirect()->route('admin.assets.index')
                         ->with('success', 'Aset berhasil diperbarui!');
    }

    public function destroy(Asset $asset)
    {
        // Menghapus data dari database
        $asset->delete();

        return redirect()->route('admin.assets.index')
                         ->with('success', 'Aset berhasil dihapus!');
    }
}