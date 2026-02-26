<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();
        $defaultPassword = Hash::make('password');

        User::updateOrCreate([
            'email' => 'admin@dummy.test',
        ], [
            'name' => 'Admin Dummy',
            'password' => $defaultPassword,
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
            'email_verified_at' => $now,
        ]);

        for ($i = 1; $i <= 10; $i++) {
            User::updateOrCreate([
                'email' => sprintf('petugas%02d@dummy.test', $i),
            ], [
                'name' => 'Petugas Dummy '.$i,
                'password' => $defaultPassword,
                'role' => User::ROLE_STAFF,
                'status' => User::STATUS_ACTIVE,
                'email_verified_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        for ($i = 1; $i <= 1000; $i++) {
            User::updateOrCreate([
                'email' => sprintf('user%04d@dummy.test', $i),
            ], [
                'name' => 'User Dummy '.$i,
                'password' => $defaultPassword,
                'role' => User::ROLE_USER,
                'status' => User::STATUS_ACTIVE,
                'email_verified_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        for ($i = 1; $i <= 100; $i++) {
            Product::updateOrCreate([
                'name' => 'Produk Dummy '.$i,
            ], [
                'description' => 'Deskripsi dummy untuk produk ke-'.$i,
                'price' => fake()->numberBetween(10000, 500000),
                'stock' => fake()->numberBetween(1, 300),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
