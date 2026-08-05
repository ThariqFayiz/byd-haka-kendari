<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('car_model_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_model_id')->constrained()->cascadeOnDelete();

            $table->string('name');              // contoh: "Comfort", "Premium"
            $table->decimal('price', 15, 2);     // harga OTR
            $table->text('specs')->nullable();   // spek singkat khusus varian
            $table->unsignedInteger('order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('car_model_variants');
    }
};