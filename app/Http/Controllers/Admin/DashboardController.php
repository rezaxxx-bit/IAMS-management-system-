<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\Checkout;
use App\Models\MaintenanceSchedule;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // 1. Ambil Statistik dengan Pengecekan Kolom Aman
        $stats = [
            'total_assets' => Asset::count(),
            'total_value' => Schema::hasColumn('assets', 'purchase_cost') ? Asset::sum('purchase_cost') : 0,
            'assets_under_maintenance' => Schema::hasColumn('assets', 'status') 
                ? Asset::where('status', 'maintenance')->count() : 0,
            'pending_checkouts' => (Schema::hasTable('checkouts') && Schema::hasColumn('checkouts', 'status'))
                ? Checkout::where('status', 'pending')->count() : 0,
        ];

        // 2. Data Grafik
        $assetDistribution = AssetCategory::has('assets')
            ->withCount('assets as count')
            ->get()
            ->map(fn($item) => ['category' => $item->name, 'count' => $item->count]);

        // 3. Aktivitas Terbaru
        $recentActivities = collect();
        if (Schema::hasTable('checkouts')) {
            $recentActivities = Checkout::with(['asset', 'user'])->latest()->take(5)->get()->map(function($item) {
                $item->type_color = 'primary'; 
                $item->icon = 'fas fa-exchange-alt';
                $item->description = "Checkout: " . ($item->asset->name ?? 'Aset Tidak Dikenal');
                return $item;
            });
        }

        // 4. Aset & Maintenance Terbaru
        $recentAssets = Asset::with('category')->latest()->take(5)->get();
        $upcomingMaintenance = Schema::hasTable('maintenance_schedules') 
            ? MaintenanceSchedule::with('asset')->latest()->take(5)->get() : collect();

        return view('admin.dashboard', compact('stats', 'assetDistribution', 'recentActivities', 'recentAssets', 'upcomingMaintenance'));
    }
}