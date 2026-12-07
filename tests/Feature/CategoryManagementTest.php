<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_kasir_tidak_boleh_mengelola_kategori(): void
    {
        $kasir = User::factory()->kasir()->create();

        $this->actingAs($kasir)->post(route('categories.store'), ['name' => 'Baru'])->assertForbidden();
        $this->assertDatabaseCount('categories', 0);
    }

    public function test_admin_menambah_kategori(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('categories.store'), ['name' => 'Alat Tulis'])
            ->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('categories', ['name' => 'Alat Tulis']);
    }

    public function test_nama_kategori_harus_unik(): void
    {
        $admin = User::factory()->admin()->create();
        Category::create(['name' => 'Minuman']);

        $this->actingAs($admin)
            ->post(route('categories.store'), ['name' => 'Minuman'])
            ->assertSessionHasErrors('name');
    }

    public function test_kategori_dengan_produk_tidak_bisa_dihapus(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();
        Product::factory()->create(['category_id' => $category->id]);

        $this->actingAs($admin)
            ->delete(route('categories.destroy', $category))
            ->assertRedirect(route('categories.index'))
            ->assertSessionHasErrors('name');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_kategori_kosong_bisa_dihapus(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        $this->actingAs($admin)
            ->delete(route('categories.destroy', $category))
            ->assertRedirect(route('categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }
}
