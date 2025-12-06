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
        Schema::create('planets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nickname')->nullable();
            $table->integer('position'); // Urutan dari matahari
            $table->string('type'); // terrestrial, gas giant, ice giant
            $table->decimal('diameter_km', 12, 2); // Diameter dalam km
            $table->decimal('distance_from_sun_km', 15, 2); // Jarak dari matahari
            $table->text('description'); // Deskripsi singkat
            $table->text('detailed_info')->nullable(); // Informasi detail
            $table->integer('moons')->default(0); // Jumlah bulan
            $table->decimal('temperature_celsius', 8, 2)->nullable(); // Suhu
            $table->string('color')->nullable(); // Warna planet
            $table->string('image_url')->nullable(); // URL gambar
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('planets');
    }
};
