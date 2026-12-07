<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('products.index'))->assertRedirect(route('login'));
    }

    public function test_kasir_tidak_boleh_masuk_master_produk(): void
    {
        $kasir = User::factory()->kasir()->create();

        $this->actingAs($kasir)->get(route('products.index'))->assertForbidden();
        $this->actingAs($kasir)->get(route('products.create'))->assertForbidden();
    }

    public function test_user_nonaktif_ditolak(): void
    {
        $user = User::factory()->admin()->inactive()->create();

        $this->actingAs($user)->get(route('products.index'))->assertForbidden();
    }

    public function test_admin_melihat_daftar_produk(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['name' => 'Kopi Bubuk']);

        $this->actingAs($admin)
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('Kopi Bubuk')
            ->assertSee($product->sku);
    }

    public function test_pencarian_produk_berdasarkan_nama_dan_sku(): void
    {
        $admin = User::factory()->admin()->create();
        Product::factory()->create(['name' => 'Teh Celup', 'sku' => 'TEH-01']);
        Product::factory()->create(['name' => 'Kopi Sachet', 'sku' => 'KOP-01']);

        $this->actingAs($admin)
            ->get(route('products.index', ['q' => 'Kopi']))
            ->assertOk()
            ->assertSee('Kopi Sachet')
            ->assertDontSee('Teh Celup');

        $this->actingAs($admin)
            ->get(route('products.index', ['q' => 'TEH-01']))
            ->assertOk()
            ->assertSee('Teh Celup')
            ->assertDontSee('Kopi Sachet');
    }

    public function test_admin_menambah_produk(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        $response = $this->actingAs($admin)->post(route('products.store'), [
            'category_id' => $category->id,
            'sku' => 'BRG-001',
            'name' => 'Sabun Mandi',
            'unit' => 'pcs',
            'price' => 5500,
            'stock' => 12,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'sku' => 'BRG-001',
            'name' => 'Sabun Mandi',
            'price' => 5500,
            'stock' => 12,
            'is_active' => true,
        ]);
    }

    public function test_sku_harus_unik(): void
    {
        $admin = User::factory()->admin()->create();
        Product::factory()->create(['sku' => 'BRG-001']);

        $this->actingAs($admin)
            ->post(route('products.store'), [
                'sku' => 'BRG-001',
                'name' => 'Duplikat',
                'unit' => 'pcs',
                'price' => 1000,
                'stock' => 1,
            ])
            ->assertSessionHasErrors('sku');

        $this->assertDatabaseCount('products', 1);
    }

    public function test_harga_dan_stok_harus_angka_bulat(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('products.store'), [
                'sku' => 'BRG-002',
                'name' => 'Harga Salah',
                'unit' => 'pcs',
                'price' => '1.500',
                'stock' => -3,
            ])
            ->assertSessionHasErrors(['price', 'stock']);
    }

    public function test_admin_mengubah_produk(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['name' => 'Nama Lama', 'price' => 1000]);

        $this->actingAs($admin)
            ->put(route('products.update', $product), [
                'sku' => $product->sku,
                'name' => 'Nama Baru',
                'unit' => 'pcs',
                'price' => 2500,
                'stock' => 7,
                'is_active' => '1',
            ])
            ->assertRedirect(route('products.index'));

        $product->refresh();
        $this->assertSame('Nama Baru', $product->name);
        $this->assertSame(2500, $product->price);
        $this->assertSame(7, $product->stock);
    }

    public function test_admin_menghapus_produk(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create();

        $this->actingAs($admin)
            ->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
