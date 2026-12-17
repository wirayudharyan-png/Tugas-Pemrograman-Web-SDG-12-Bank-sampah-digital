<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('nasabah')->index()->after('password');
            $table->string('phone', 20)->nullable()->after('role');
            $table->text('address')->nullable()->after('phone');
            // Saldo poin disimpan sebagai cache; sumber kebenaran tetap tabel point_ledgers.
            $table->unsignedBigInteger('points_balance')->default(0)->after('address');
            // Total berat setoran seumur hidup (gram) -> menentukan level nasabah.
            $table->unsignedBigInteger('lifetime_weight_grams')->default(0)->after('points_balance');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'address', 'points_balance', 'lifetime_weight_grams']);
        });
    }
};
