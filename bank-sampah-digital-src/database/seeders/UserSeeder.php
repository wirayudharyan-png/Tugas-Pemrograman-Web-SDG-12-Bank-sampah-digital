<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['Admin Bank Sampah', 'admin@banksampah.test', Role::Admin],
            ['Petugas Budi', 'petugas@banksampah.test', Role::Petugas],
            ['Siti Aminah', 'nasabah1@banksampah.test', Role::Nasabah],
            ['Joko Prasetyo', 'nasabah2@banksampah.test', Role::Nasabah],
            ['Rina Wulandari', 'nasabah3@banksampah.test', Role::Nasabah],
        ];

        foreach ($accounts as [$name, $email, $role]) {
            User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => 'password', 'role' => $role, 'phone' => '0812'.random_int(10000000, 99999999)]
            );
        }
    }
}
