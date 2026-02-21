<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Kolom Relasi
            $table->foreignId('department_id')->nullable()->after('id')->constrained('departments');
            
            // Kolom Identitas & Role
            $table->enum('role', ['admin', 'manager', 'staff'])->default('staff')->after('password');
            $table->enum('status', ['active', 'inactive'])->default('active')->after('role');
            
            // Kolom Tambahan yang diminta Seeder
            $table->string('phone')->nullable()->after('status');
            $table->text('address')->nullable()->after('phone');
            
            // Kolom Log
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip')->nullable();
            
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropColumn(['department_id', 'role', 'status', 'phone', 'address', 'last_login_at', 'last_login_ip']);
            $table->dropSoftDeletes();
        });
    }
};