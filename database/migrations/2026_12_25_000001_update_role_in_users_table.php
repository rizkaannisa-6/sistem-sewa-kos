<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 50)->default('penyewa')->change();
        });

        DB::table('users')->where('role', 'Superadmin')->update(['role' => 'pemilik_kos']);
        DB::table('users')->where('role', 'Admin')->update(['role' => 'pengelola']);

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['pemilik_kos', 'pengelola', 'penyewa'])->default('penyewa')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 50)->default('Admin')->change();
        });

        DB::table('users')->where('role', 'pemilik_kos')->update(['role' => 'Superadmin']);
        DB::table('users')->whereIn('role', ['pengelola', 'penyewa'])->update(['role' => 'Admin']);

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['Superadmin', 'Admin'])->change();
        });
    }
};
