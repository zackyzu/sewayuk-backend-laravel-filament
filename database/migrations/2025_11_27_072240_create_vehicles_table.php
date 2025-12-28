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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('brand_id')->constrained('brands')->cascadeOnDelete();
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->decimal('price_per_day', 15, 2);

            // Spesifikasi
            $table->string('category'); // Mobil / Motor
            $table->string('transmission'); // Manual / Matic
            $table->string('fuel'); // Bensin / Solar
            $table->string('engine_capacity'); // 2500cc
            $table->integer('seats'); // 7

            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
