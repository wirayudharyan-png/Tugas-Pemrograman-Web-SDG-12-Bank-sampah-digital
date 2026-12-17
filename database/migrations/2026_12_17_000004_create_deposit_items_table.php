<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deposit_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deposit_id')->constrained()->cascadeOnDelete();
            $table->foreignId('waste_category_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('weight_grams');
            // Snapshot: perubahan harga/poin kategori di kemudian hari tidak mengubah riwayat.
            $table->unsignedInteger('points_per_kg');
            $table->unsignedInteger('price_per_kg');
            $table->unsignedSmallInteger('multiplier_percent')->default(100);
            $table->unsignedInteger('points');
            $table->unsignedBigInteger('subtotal_value')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deposit_items');
    }
};
