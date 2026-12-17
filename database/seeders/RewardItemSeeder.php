<?php

namespace Database\Seeders;

use App\Models\RewardItem;
use Illuminate\Database\Seeder;

class RewardItemSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['Beras premium 5 kg', 'Beras pulen kemasan 5 kg.', 'pak', 650, 40],
            ['Minyak goreng 1 liter', 'Minyak goreng kemasan pouch.', 'liter', 170, 60],
            ['Gula pasir 1 kg', null, 'kg', 180, 50],
            ['Telur ayam 1 kg', 'Sekitar 16 butir.', 'kg', 300, 30],
            ['Mie instan (1 dus)', 'Isi 40 bungkus.', 'dus', 1100, 15],
            ['Paket sembako hemat', 'Beras 5 kg, minyak 2 liter, gula 1 kg.', 'paket', 1200, 10],
        ];

        foreach ($rows as [$name, $description, $unit, $cost, $stock]) {
            RewardItem::updateOrCreate(
                ['name' => $name],
                ['description' => $description, 'unit' => $unit, 'points_cost' => $cost, 'stock' => $stock, 'is_active' => true]
            );
        }
    }
}
