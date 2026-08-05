<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('car_models', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->string('thumbnail')->nullable();

            // Spesifikasi utama (tampil di halaman detail)
            $table->string('range_km')->nullable();          // contoh: "410 km"
            $table->string('battery_capacity')->nullable();  // contoh: "60.5 kWh"
            $table->string('acceleration')->nullable();      // contoh: "7.3 detik"
            $table->string('charging_time')->nullable();     // contoh: "30 menit (30-80%)"

            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();

            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->unsignedInteger('order')->default(0);

            $table->timestamps();

            $table->index(['status', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('car_models');
    }
};