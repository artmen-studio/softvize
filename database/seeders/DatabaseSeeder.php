<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Discount;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $electronics = Category::create(['name' => 'Electronics', 'slug' => 'electronics']);
        $books = Category::create(['name' => 'Books', 'slug' => 'books']);
        $clothing = Category::create(['name' => 'Clothing', 'slug' => 'clothing']);

        // Category-wide rule: electronics get 5% off.
        $electronics->discounts()->create([
            'label' => '5% off all electronics',
            'type' => Discount::TYPE_PERCENTAGE,
            'amount' => 500, // basis points
        ]);

        Product::create([
            'category_id' => $electronics->id,
            'title' => 'Wireless Headphones',
            'description' => 'Over-ear wireless headphones with 30-hour battery life and active noise cancellation.',
            'price_pence' => 14999,
        ]);

        Product::create([
            'category_id' => $electronics->id,
            'title' => '4K Action Camera',
            'description' => 'Compact 4K action camera with image stabilisation and waterproof housing.',
            'price_pence' => 24900,
        ]);

        $novel = Product::create([
            'category_id' => $books->id,
            'title' => 'The Pragmatic Programmer',
            'description' => 'A classic guide to becoming a better software developer.',
            'price_pence' => 2999,
        ]);

        // Product-specific rule: this single book has a £2 launch discount.
        $novel->discounts()->create([
            'label' => '£2 launch discount',
            'type' => Discount::TYPE_FIXED,
            'amount' => 200,
        ]);

        Product::create([
            'category_id' => $clothing->id,
            'title' => 'Organic Cotton T-Shirt',
            'description' => 'GOTS-certified organic cotton, ethically produced.',
            'price_pence' => 2500,
        ]);

        $standard = Customer::create([
            'name' => 'Standard Shopper',
            'email' => 'standard@example.com',
            'is_special' => false,
        ]);

        $special = Customer::create([
            'name' => 'Loyalty Member',
            'email' => 'loyalty@example.com',
            'is_special' => true,
        ]);

        // Customer-wide rule: this customer gets 10% off everything.
        $special->discounts()->create([
            'label' => 'Loyalty member: 10% off',
            'type' => Discount::TYPE_PERCENTAGE,
            'amount' => 1000,
        ]);
    }
}
