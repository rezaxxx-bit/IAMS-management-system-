<?php

namespace App\Http\Controllers; // Pastikan TIDAK ada kata \Admin di sini

use App\Http\Controllers\Controller;
use App\Models\Asset;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Menampilkan Laporan Aset
     */
    public function assets()
    {
        // Mengambil data barang
        $assets = Asset::with(['category'])->latest()->get();
        
        // Membuka piring tampilan
        return view('admin.reports.assets', compact('assets'));
    }

    public function transactions()
    {
        return view('admin.reports.transactions');
    }

    public function maintenance()
    {
        return view('admin.reports.maintenance');
    }
}