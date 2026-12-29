<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_products_with_pagination(): void
    {
        Product::factory()->count(12)->create();

        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonStructure(['data', 'links', 'meta'])
            ->assertJsonCount(10, 'data');
    }

    public function test_it_creates_a_product(): void
    {
        $response = $this->postJson('/api/products', [
            'name' => 'Laptop Lenovo',
            'description' => '16 Go RAM',
            'price' => 8500,
            'quantity' => 10,
        ]);

        $response->assertCreated()
            ->assertJsonPath('message', 'Produit créé avec succès')
            ->assertJsonPath('data.name', 'Laptop Lenovo');

        $this->assertDatabaseHas('products', ['name' => 'Laptop Lenovo']);
    }

    public function test_it_validates_product_creation(): void
    {
        $this->postJson('/api/products', [
            'name' => '',
            'price' => -10,
            'quantity' => -2,
        ])->assertUnprocessable()
          ->assertJsonValidationErrors(['name', 'price', 'quantity']);
    }

    public function test_it_shows_a_product(): void
    {
        $product = Product::factory()->create(['name' => 'Clavier']);

        $this->getJson("/api/products/{$product->id}")
            ->assertOk()
            ->assertJsonPath('data.name', 'Clavier');
    }

    public function test_it_updates_a_product_partially(): void
    {
        $product = Product::factory()->create(['price' => 100]);

        $this->patchJson("/api/products/{$product->id}", ['price' => 90])
            ->assertOk()
            ->assertJsonPath('data.price', '90.00');

        $this->assertDatabaseHas('products', ['id' => $product->id, 'price' => 90]);
    }

    public function test_it_deletes_a_product(): void
    {
        $product = Product::factory()->create();

        $this->deleteJson("/api/products/{$product->id}")->assertNoContent();

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_it_filters_by_name_and_price(): void
    {
        Product::factory()->create(['name' => 'Lenovo ThinkPad', 'price' => 8500]);
        Product::factory()->create(['name' => 'Mouse', 'price' => 100]);

        $this->getJson('/api/products?name=Lenovo&price_min=5000&price_max=9000')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Lenovo ThinkPad');
    }

    public function test_it_ignores_unsupported_sort_columns_safely(): void
    {
        Product::factory()->create();

        $this->getJson('/api/products?sort=not_a_column&direction=desc')
            ->assertOk()
            ->assertJsonStructure(['data', 'links', 'meta']);
    }
}
