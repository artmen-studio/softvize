<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Discount;
use App\Models\Product;
use App\Services\PricingEngine;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PricingEngineTest extends TestCase
{
    use RefreshDatabase;

    private PricingEngine $engine;

    protected function setUp(): void
    {
        parent::setUp();
        $this->engine = app(PricingEngine::class);
    }

    public function test_returns_base_price_when_no_discounts_apply(): void
    {
        $product = $this->makeProduct(price: 10000);

        $breakdown = $this->engine->priceFor($product);

        $this->assertSame(10000, $breakdown->basePence);
        $this->assertSame(10000, $breakdown->finalPence);
        $this->assertSame(0, $breakdown->totalSavingsPence());
        $this->assertEmpty($breakdown->appliedDiscounts);
    }

    public function test_applies_category_percentage_discount(): void
    {
        $category = Category::create(['name' => 'Electronics', 'slug' => 'electronics']);
        $category->discounts()->create([
            'label' => '5% off electronics',
            'type' => Discount::TYPE_PERCENTAGE,
            'amount' => 500,
        ]);
        $product = $this->makeProduct(price: 10000, category: $category);

        $breakdown = $this->engine->priceFor($product);

        $this->assertSame(9500, $breakdown->finalPence);
        $this->assertCount(1, $breakdown->appliedDiscounts);
        $this->assertSame(500, $breakdown->appliedDiscounts[0]['amount_pence']);
    }

    public function test_customer_discount_stacks_on_category_discount(): void
    {
        // £100 - 5% category = £95 - 10% loyalty = £85.50
        $category = Category::create(['name' => 'Electronics', 'slug' => 'electronics']);
        $category->discounts()->create([
            'label' => '5% off',
            'type' => Discount::TYPE_PERCENTAGE,
            'amount' => 500,
        ]);
        $product = $this->makeProduct(price: 10000, category: $category);

        $customer = Customer::create([
            'name' => 'Loyal',
            'email' => 'l@example.test',
            'is_special' => true,
        ]);
        $customer->discounts()->create([
            'label' => '10% loyalty',
            'type' => Discount::TYPE_PERCENTAGE,
            'amount' => 1000,
        ]);

        $breakdown = $this->engine->priceFor($product, $customer);

        $this->assertSame(8550, $breakdown->finalPence);
        $this->assertCount(2, $breakdown->appliedDiscounts);
    }

    public function test_product_specific_fixed_discount_applies_before_other_rules(): void
    {
        $category = Category::create(['name' => 'Books', 'slug' => 'books']);
        $product = $this->makeProduct(price: 3000, category: $category);
        $product->discounts()->create([
            'label' => '£2 off',
            'type' => Discount::TYPE_FIXED,
            'amount' => 200,
        ]);

        $customer = Customer::create([
            'name' => 'Loyal',
            'email' => 'l2@example.test',
            'is_special' => true,
        ]);
        $customer->discounts()->create([
            'label' => '10% loyalty',
            'type' => Discount::TYPE_PERCENTAGE,
            'amount' => 1000,
        ]);

        $breakdown = $this->engine->priceFor($product, $customer);

        // £30 -> £28 (fixed) -> £25.20 (10%)
        $this->assertSame(2520, $breakdown->finalPence);
        $this->assertSame('£2 off', $breakdown->appliedDiscounts[0]['label']);
        $this->assertSame('10% loyalty', $breakdown->appliedDiscounts[1]['label']);
    }

    public function test_inactive_discounts_are_skipped(): void
    {
        $category = Category::create(['name' => 'X', 'slug' => 'x']);
        $category->discounts()->create([
            'label' => 'disabled',
            'type' => Discount::TYPE_PERCENTAGE,
            'amount' => 500,
            'is_active' => false,
        ]);
        $product = $this->makeProduct(price: 5000, category: $category);

        $breakdown = $this->engine->priceFor($product);

        $this->assertSame(5000, $breakdown->finalPence);
        $this->assertEmpty($breakdown->appliedDiscounts);
    }

    public function test_fixed_discount_cannot_make_price_negative(): void
    {
        $category = Category::create(['name' => 'X', 'slug' => 'x']);
        $product = $this->makeProduct(price: 100, category: $category);
        $product->discounts()->create([
            'label' => 'big discount',
            'type' => Discount::TYPE_FIXED,
            'amount' => 99999,
        ]);

        $breakdown = $this->engine->priceFor($product);

        $this->assertSame(0, $breakdown->finalPence);
        $this->assertSame(100, $breakdown->appliedDiscounts[0]['amount_pence']);
    }

    public function test_customer_discount_is_ignored_when_no_customer_passed(): void
    {
        $product = $this->makeProduct(price: 10000);

        $customer = Customer::create([
            'name' => 'Loyal',
            'email' => 'l3@example.test',
            'is_special' => true,
        ]);
        $customer->discounts()->create([
            'label' => '10% loyalty',
            'type' => Discount::TYPE_PERCENTAGE,
            'amount' => 1000,
        ]);

        $breakdown = $this->engine->priceFor($product);

        $this->assertSame(10000, $breakdown->finalPence);
        $this->assertEmpty($breakdown->appliedDiscounts);
    }

    public function test_percentage_rounding_uses_integer_division(): void
    {
        // 3% of 333p = 9.99p, intdiv -> 9p subtracted, final 324p.
        $category = Category::create(['name' => 'X', 'slug' => 'x']);
        $category->discounts()->create([
            'label' => '3%',
            'type' => Discount::TYPE_PERCENTAGE,
            'amount' => 300,
        ]);
        $product = $this->makeProduct(price: 333, category: $category);

        $breakdown = $this->engine->priceFor($product);

        $this->assertSame(324, $breakdown->finalPence);
    }

    private function makeProduct(int $price, ?Category $category = null): Product
    {
        $category ??= Category::create([
            'name' => 'Default',
            'slug' => 'default-'.uniqid(),
        ]);

        return Product::create([
            'category_id' => $category->id,
            'title' => 'Test Product',
            'description' => 'Test description',
            'price_pence' => $price,
        ]);
    }
}
