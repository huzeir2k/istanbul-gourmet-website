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

    public function test_links_are_secure_behind_the_host_proxy(): void
    {
        $this->get('http://shop.example/', ['X-Forwarded-Proto' => 'https'])
            ->assertOk()
            ->assertSee('rel="canonical" href="https://shop.example', false)
            ->assertDontSee('http://shop.example', false);
    }

    public function test_structured_data_is_valid_json(): void
    {
        // Blade treats an unescaped @context as a directive, which breaks the page.
        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $this->get('/')->getContent(), $match);

        $data = json_decode($match[1] ?? '', true);
        $this->assertSame('https://schema.org', $data['@context'] ?? null);
        $this->assertSame('GroceryStore', $data['@type'] ?? null);
    }

    public function test_saved_dark_mode_is_applied_before_the_page_is_drawn(): void
    {
        // If this ran after the styles and scripts, a dark page would flash white first.
        $this->get('/')->assertSeeInOrder(["getItem('igm-theme')", 'rel="stylesheet"'], false);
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
