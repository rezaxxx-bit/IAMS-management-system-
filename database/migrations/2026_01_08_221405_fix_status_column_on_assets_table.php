<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('assets', function (Blueprint $table) {
            // Kita ubah tipenya jadi string biasa supaya muat kata "active", "broken", dll.
            $table->string('status')->default('active')->change();
        });
    }

    public function down(): void {
        // Tidak perlu diisi tidak apa-apa
    }
};