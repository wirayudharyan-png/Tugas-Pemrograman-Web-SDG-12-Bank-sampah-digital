<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Urutan penting: pengguna & master data dulu, baru transaksi demo
     * (transaksi demo memakai service sehingga poin & level ikut terhitung).
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            WasteCategorySeeder::class,
            RewardItemSeeder::class,
            DemoTransactionSeeder::class,
        ]);
    }
}
