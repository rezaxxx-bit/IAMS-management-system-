<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // PASTIKAN MENGGUNAKAN 'create', BUKAN 'table'
        Schema::create('checkouts', function (Blueprint $table) {
            $table->id();
            $table->string('status')->default('pending'); // Kolom status yang tadi error
            
            // Tambahkan kolom lain yang kamu butuhkan, contoh:
            $table->foreignId('asset_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->date('checkout_date');
            $table->date('expected_return_date')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('checkouts');
    }
};