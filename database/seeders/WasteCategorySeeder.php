<?php

namespace Database\Seeders;

use App\Models\WasteCategory;
use Illuminate\Database\Seeder;

class WasteCategorySeeder extends Seeder
{
    public function run(): void
    {
        // 1 poin ≈ Rp100 dari harga jual ke pengepul.
        $rows = [
            ['Botol plastik PET', 'Botol air mineral & minuman, bersih dan tanpa tutup.', 40, 4000],
            ['Plastik keras (HDPE/PP)', 'Ember, galon, toples, wadah deterjen.', 30, 3000],
            ['Kardus', 'Kardus kemasan, kering dan dilipat.', 20, 2000],
            ['Kertas HVS & koran', 'Kertas putih, buku bekas, koran.', 25, 2500],
            ['Besi & logam', 'Paku, kaleng besi, peralatan rusak.', 35, 3500],
            ['Kaleng aluminium', 'Kaleng minuman dan makanan aluminium.', 120, 12000],
            ['Botol & pecahan kaca', 'Botol kaca bening/berwarna.', 5, 500],
        ];

        foreach ($rows as [$name, $description, $points, $price]) {
            WasteCategory::updateOrCreate(
                ['name' => $name],
                ['description' => $description, 'points_per_kg' => $points, 'price_per_kg' => $price, 'is_active' => true]
            );
        }
    }
}
