<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan perintah membuat tabel locations.
     */
    public function up(): void
    {
        // Perintah CREATE digunakan untuk membuat tabel dari nol
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Tempat menyimpan nama lokasi/ruangan
            $table->text('description')->nullable(); // Penjelasan tambahan (boleh kosong)
            $table->timestamps(); // Membuat kolom created_at dan updated_at
        });
    }

    /**
     * Menghapus tabel locations jika migrasi dibatalkan.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};