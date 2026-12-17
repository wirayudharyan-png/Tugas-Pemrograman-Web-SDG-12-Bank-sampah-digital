<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deposits', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique();                       // STR-20261217-00001
            $table->foreignId('user_id')->constrained()->restrictOnDelete();    // nasabah
            $table->foreignId('officer_id')->constrained('users')->restrictOnDelete(); // petugas
            $table->unsignedInteger('total_weight_grams')->default(0);
            $table->unsignedInteger('total_points')->default(0);
            $table->unsignedBigInteger('total_value')->default(0);      // estimasi nilai jual (Rp)
            $table->string('status', 20)->default('completed')->index(); // completed | void
            $table->string('note')->nullable();
            $table->timestamp('deposited_at')->index();
            $table->timestamp('voided_at')->nullable();
            $table->foreignId('voided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('void_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deposits');
    }
};
