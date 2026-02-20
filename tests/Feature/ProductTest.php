<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Product;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    // helper buat login dan dapat token
    private function loginAs(string $role = 'user'): string
    {
        $user  = User::factory()->create(['role' => $role]);
        $token = $user->createToken('auth_token')->plainTextToken;
        return $token;
    }

    // helper buat buat product dummy
    private function createProduct(array $override = []): Product
    {
        return Product::factory()->create(array_merge([
            'name'  => 'Laptop Test',
            'price' => 5000000,
            'stock' => 10,
        ], $override));
    }

    // ===========================
    // GET PRODUCTS
    // ===========================

    public function test_dapat_ambil_semua_produk()
    {
        $token = $this->loginAs('user');
        Product::factory()->count(3)->create();

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                         ->getJson('/api/v1/products');

        $response->assertStatus(200)
                 ->assertJson(['success' => true])
                 ->assertJsonStructure(['data', 'meta', 'links']);
    }

    public function test_tidak_bisa_akses_tanpa_token()
    {
        $response = $this->getJson('/api/v1/products');
        $response->assertStatus(401);
    }

    public function test_dapat_search_produk()
    {
        $token = $this->loginAs('user');
        Product::factory()->create(['name' => 'Laptop Gaming']);
        Product::factory()->create(['name' => 'Mouse Wireless']);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                         ->getJson('/api/v1/products?search=Laptop');

        $response->assertStatus(200);
        $data = $response->json('data');
        $this->assertCount(1, $data);
    }

    // ===========================
    // CREATE PRODUCT
    // ===========================

    public function test_admin_dapat_buat_produk()
    {
        $token = $this->loginAs('admin');

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                         ->postJson('/api/v1/products', [
                             'name'        => 'Produk Baru',
                             'description' => 'Deskripsi produk',
                             'price'       => 1000000,
                             'stock'       => 10,
                         ]);

        $response->assertStatus(201)
                 ->assertJson([
                     'success' => true,
                     'data'    => ['name' => 'Produk Baru']
                 ]);

        // pastiin data beneran masuk ke database
        $this->assertDatabaseHas('products', ['name' => 'Produk Baru']);
    }

    public function test_user_biasa_tidak_bisa_buat_produk()
    {
        $token = $this->loginAs('user');

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                         ->postJson('/api/v1/products', [
                             'name'  => 'Produk Baru',
                             'price' => 1000000,
                             'stock' => 10,
                         ]);

        $response->assertStatus(403);
    }

    public function test_buat_produk_gagal_jika_data_tidak_lengkap()
    {
        $token = $this->loginAs('admin');

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                         ->postJson('/api/v1/products', []);

        $response->assertStatus(422)
                 ->assertJson(['success' => false]);
    }

    // ===========================
    // UPDATE PRODUCT
    // ===========================

    public function test_admin_dapat_update_produk()
    {
        $token   = $this->loginAs('admin');
        $product = $this->createProduct();

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                         ->putJson("/api/v1/products/{$product->id}", [
                             'name'  => 'Produk Updated',
                             'price' => 2000000,
                             'stock' => 5,
                         ]);

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'data'    => ['name' => 'Produk Updated']
                 ]);

        $this->assertDatabaseHas('products', ['name' => 'Produk Updated']);
    }

    // ===========================
    // DELETE PRODUCT
    // ===========================

    public function test_admin_dapat_hapus_produk()
    {
        $token   = $this->loginAs('admin');
        $product = $this->createProduct();

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                         ->deleteJson("/api/v1/products/{$product->id}");

        $response->assertStatus(200)
                 ->assertJson(['success' => true]);

        // pastiin data beneran terhapus dari database
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_hapus_produk_tidak_ada_return_404()
    {
        $token = $this->loginAs('admin');

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                         ->deleteJson('/api/v1/products/9999');

        $response->assertStatus(404);
    }
}
