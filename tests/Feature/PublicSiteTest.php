<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_load(): void
    {
        $this->get('/')->assertOk();
        $this->get('/shop')->assertOk();
    }

    public function test_replaced_pages_redirect(): void
    {
        $this->get('/about')->assertRedirect('/#story');
        $this->get('/contact')->assertRedirect('/#visit');
        $this->get('/products/12')->assertRedirect('/shop');
    }

    public function test_product_list_includes_category_and_skips_inactive(): void
    {
        $category = Category::create(['name' => 'Desserts', 'slug' => 'desserts']);
        Product::create(['name' => 'Honey Cake', 'slug' => 'honey-cake', 'category_id' => $category->id]);
        Product::create(['name' => 'Hidden', 'slug' => 'hidden', 'is_active' => false]);

        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.category.slug', 'desserts');
    }
}
