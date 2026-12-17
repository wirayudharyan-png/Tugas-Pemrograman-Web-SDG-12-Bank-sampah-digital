<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buku besar poin: setiap perubahan saldo tercatat (audit trail).
     * type: earn | redeem | refund | reversal
     */
    public function up(): void
    {
        Schema::create('point_ledgers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20);
            $table->integer('points');                       // positif = masuk, negatif = keluar
            $table->unsignedBigInteger('balance_after');
            $table->string('description');
            $table->nullableMorphs('reference');             // Deposit atau Redemption
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('point_ledgers');
    }
};
