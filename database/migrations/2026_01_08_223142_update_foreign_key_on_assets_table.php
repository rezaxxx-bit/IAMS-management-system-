<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
    Schema::table('assets', function (Blueprint $table) {
        // Hapus dulu aturan lama
        $table->dropForeign(['category_id']);
        // Pasang aturan baru: Kalau kategori dihapus, aset ikut dihapus (onDelete cascade)
        $table->foreign('category_id')
              ->references('id')->on('asset_categories')
              ->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            //
        });
    }
};
