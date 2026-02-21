<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('assets', function (Blueprint $table) {
            // Kita buat semua kolom ini boleh kosong supaya tidak error lagi
            $columns = [
                'current_value', 
                'purchase_price', 
                'purchase_date',
                'brand',
                'model',
                'serial_number',
                'description',
                'warranty_expiry'
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('assets', $column)) {
                    $table->string($column)->nullable()->change();
                }
            }
        });
    }

    public function down(): void {
        // Kosongkan saja untuk mempermudah
    }
};