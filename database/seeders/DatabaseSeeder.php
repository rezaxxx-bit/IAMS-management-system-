<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. RoleSeeder sudah kita perbaiki dan SUDAH JALAN ✅
        $this->call(RoleSeeder::class);
        
        // 2. AssetSeeder tadi sudah muncul di log, berarti sudah ada filenya ✅
        $this->call(AssetSeeder::class);
        
        // --- BAGIAN DI BAWAH INI HARUS DIMATIKAN DULU ---
        // Karena filenya belum dibuat, jadi kita kasih tanda // supaya tidak error
        
        // $this->call(TransactionSeeder::class);
        // $this->call(CheckoutSeeder::class);
        // $this->call(MaintenanceSeeder::class);
        
        // if (app()->environment('local')) {
        //     $this->call(DemoDataSeeder::class);
        // }
    }
}