<?php

namespace Database\Seeders;

use App\Models\Deposit;
use App\Models\RewardItem;
use App\Models\User;
use App\Models\WasteCategory;
use App\Services\DepositService;
use App\Services\RedemptionService;
use Illuminate\Database\Seeder;

class DemoTransactionSeeder extends Seeder
{
    public function run(DepositService $deposits, RedemptionService $redemptions): void
    {
        // Jangan menggandakan data demo jika seeder dijalankan ulang tanpa migrate:fresh.
        if (Deposit::query()->exists()) {
            return;
        }

        $officer = User::where('email', 'petugas@banksampah.test')->firstOrFail();
        $nasabah = User::nasabah()->orderBy('id')->get();
        $categories = WasteCategory::active()->get();

        // 18 setoran tersebar dalam ±5 bulan terakhir (pola deterministik agar mudah dites).
        for ($i = 0; $i < 18; $i++) {
            $items = $categories->shuffle()->take(2 + $i % 2)->map(fn ($c) => [
                'waste_category_id' => $c->id,
                'weight_kg' => round(1.5 + (($i * 7 + $c->id * 3) % 120) / 10, 2),
            ])->values()->all();

            $deposits->record(
                $nasabah[$i % $nasabah->count()],
                $officer,
                $items,
                'Data demo',
                now()->subDays(150 - $i * 8)->setTime(9 + $i % 6, 15),
            );
        }

        // Satu penukaran selesai & satu masih menunggu (hanya bila saldo cukup).
        $rich = User::nasabah()->orderByDesc('points_balance')->first();
        $oil = RewardItem::where('name', 'Minyak goreng 1 liter')->first();
        $sugar = RewardItem::where('name', 'Gula pasir 1 kg')->first();

        if ($rich && $rich->points_balance >= $oil->points_cost + $sugar->points_cost) {
            $done = $redemptions->request($rich, $oil, 1);
            $redemptions->complete($done, $officer);
            $redemptions->request($rich, $sugar, 1);
        }
    }
}
