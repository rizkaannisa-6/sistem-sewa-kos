<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained('properties')->cascadeOnDelete();
            $table->string('room_number', 50);
            $table->integer('floor')->default(1);
            $table->string('room_type', 100);
            $table->decimal('area_sqm', 8, 2)->nullable();
            $table->decimal('monthly_price', 12, 2);
            $table->enum('status', ['Tersedia', 'Terisi', 'Perbaikan', 'Dipesan'])->default('Tersedia');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->unique(['property_id', 'room_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
