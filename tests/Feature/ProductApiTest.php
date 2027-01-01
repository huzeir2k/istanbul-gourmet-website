<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    private function product(array $fields = []): Product
    {
        static $n = 0;
        $n++;

        return Product::create(array_merge(['name' => "Product $n", 'slug' => "product-$n"], $fields));
    }

    public function test_guests_cannot_change_products(): void
    {
        $product = $this->product();
        $name = $product->name;

        $this->postJson('/api/products', ['name' => 'New', 'slug' => 'new'])->assertUnauthorized();
        $this->patchJson("/api/products/{$product->id}", ['name' => 'Changed'])->assertUnauthorized();
        $this->deleteJson("/api/products/{$product->id}")->assertUnauthorized();

        $this->assertSame($name, $product->fresh()->name);
        $this->assertDatabaseCount('products', 1);
    }

    public function test_signed_in_visitors_without_permission_cannot_change_products(): void
    {
        $product = $this->product();
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/products', ['name' => 'New', 'slug' => 'new'])->assertForbidden();
        $this->patchJson("/api/products/{$product->id}", ['name' => 'Changed'])->assertForbidden();
        $this->deleteJson("/api/products/{$product->id}")->assertForbidden();

        $this->assertDatabaseCount('products', 1);
        $this->assertNotSame('Changed', $product->fresh()->name);
    }

    public function test_a_hidden_product_cannot_be_opened_by_id(): void
    {
        $shown = $this->product();
        $hidden = $this->product(['is_active' => false]);

        $this->getJson("/api/products/{$shown->id}")->assertOk()->assertJsonPath('slug', $shown->slug);
        $this->getJson("/api/products/{$hidden->id}")->assertNotFound();
    }

    public function test_the_list_can_be_searched_filtered_and_sorted(): void
    {
        $bakery = Category::create(['name' => 'Bakery', 'slug' => 'bakery']);
        $this->product(['name' => 'Simit', 'category_id' => $bakery->id, 'price_cents' => 150]);
        $this->product(['name' => 'Börek', 'category_id' => $bakery->id, 'price_cents' => 650]);
        $this->product(['name' => 'Turkish Tea', 'price_cents' => 900]);

        $this->getJson('/api/products?q=simit')->assertJsonCount(1, 'data')->assertJsonPath('data.0.name', 'Simit');

        $this->getJson("/api/products?category_id={$bakery->id}&sort_by=price_cents&sort_order=desc")
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.name', 'Börek')
            ->assertJsonPath('data.1.name', 'Simit');

        // An unknown sort field falls back to name order instead of reaching the query.
        $this->getJson('/api/products?sort_by=password')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Börek');
    }

    public function test_page_size_is_capped(): void
    {
        for ($i = 0; $i < 3; $i++) {
            $this->product();
        }

        $this->getJson('/api/products?per_page=1')->assertJsonPath('per_page', 1)->assertJsonCount(1, 'data');
        $this->getJson('/api/products?per_page=100000')->assertJsonPath('per_page', 100);
        $this->getJson('/api/products?per_page=0')->assertJsonPath('per_page', 1);
    }
}
