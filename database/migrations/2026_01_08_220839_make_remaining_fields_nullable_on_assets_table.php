<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('assets', function (Blueprint $table) {
            // Kita hanya perbaiki yang bikin error "default value" tadi
            if (Schema::hasColumn('assets', 'purchase_price')) {
                $table->decimal('purchase_price', 15, 2)->nullable()->change();
            }
        });
    }

    public function down(): void {
        Schema::table('assets', function (Blueprint $table) {
            $table->decimal('purchase_price', 15, 2)->nullable(false)->change();
        });
    }
};