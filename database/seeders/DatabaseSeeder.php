<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create owner and cashier
        \App\Models\User::factory()->create([
            'name' => 'Pemilik',
            'email' => 'owner@kasir.test',
            'role' => 'owner',
            'password' => 'password',
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Kasir',
            'email' => 'kasir@kasir.test',
            'role' => 'cashier',
            'password' => 'password',
        ]);

        // Sample menus
        \App\Models\Menu::insert([
            ['nama_menu' => 'Kebab Ayam', 'kategori' => 'makanan', 'harga' => 12000, 'status' => true, 'created_at'=>now(), 'updated_at'=>now()],
            ['nama_menu' => 'Kebab Daging', 'kategori' => 'makanan', 'harga' => 12000, 'status' => true, 'created_at'=>now(), 'updated_at'=>now()],
            ['nama_menu' => 'Kebab Lumpur', 'kategori' => 'makanan', 'harga' => 8000, 'status' => true, 'created_at'=>now(), 'updated_at'=>now()],
            ['nama_menu' => 'Teh Manis', 'kategori' => 'minuman', 'harga' => 3000, 'status' => true, 'created_at'=>now(), 'updated_at'=>now()],
        ]);

        // Sample promos
        \App\Models\Promo::create(['nama' => 'Diskon 5K', 'jenis' => 'nominal', 'nilai' => 5000, 'status' => true]);
        \App\Models\Promo::create(['nama' => 'Diskon 10%', 'jenis' => 'persentase', 'nilai' => 10, 'status' => true]);
    }
}
