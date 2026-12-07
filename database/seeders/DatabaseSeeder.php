<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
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
        // Akun awal. Password WAJIB diganti setelah login pertama di produksi.
        User::factory()->create([
            'name' => 'Admin TKSPOS',
            'email' => 'admin@tkspos.test',
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        User::factory()->create([
            'name' => 'Kasir TKSPOS',
            'email' => 'kasir@tkspos.test',
            'role' => User::ROLE_KASIR,
            'is_active' => true,
        ]);

        $sembako = Category::create(['name' => 'Sembako']);
        $minuman = Category::create(['name' => 'Minuman']);

        Product::create([
            'category_id' => $sembako->id,
            'sku' => 'SMB-001',
            'name' => 'Beras Premium 5kg',
            'unit' => 'karung',
            'price' => 68000,
            'stock' => 25,
        ]);

        Product::create([
            'category_id' => $sembako->id,
            'sku' => 'SMB-002',
            'name' => 'Minyak Goreng 1L',
            'unit' => 'botol',
            'price' => 18000,
            'stock' => 40,
        ]);

        Product::create([
            'category_id' => $minuman->id,
            'sku' => 'MNM-001',
            'name' => 'Air Mineral 600ml',
            'unit' => 'botol',
            'price' => 4000,
            'stock' => 120,
        ]);
    }
}
