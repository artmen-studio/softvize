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

        Product::create([
            'category_id' => $electronics->id,
            'title' => 'Bluetooth Smart Speaker',
            'description' => 'Portable speaker with 360-degree sound and 12-hour battery life.',
            'price_pence' => 7999,
        ]);

        Product::create([
            'category_id' => $electronics->id,
            'title' => 'USB-C Docking Station',
            'description' => 'Eight-port hub with dual 4K HDMI output, Ethernet, and 100W passthrough charging.',
            'price_pence' => 6499,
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
            'category_id' => $books->id,
            'title' => 'Clean Code',
            'description' => 'A handbook of agile software craftsmanship by Robert C. Martin.',
            'price_pence' => 3250,
        ]);

        Product::create([
            'category_id' => $books->id,
            'title' => 'Designing Data-Intensive Applications',
            'description' => 'The big ideas behind reliable, scalable, and maintainable systems by Martin Kleppmann.',
            'price_pence' => 4200,
        ]);

        Product::create([
            'category_id' => $clothing->id,
            'title' => 'Organic Cotton T-Shirt',
            'description' => 'GOTS-certified organic cotton, ethically produced.',
            'price_pence' => 2500,
        ]);

        Product::create([
            'category_id' => $clothing->id,
            'title' => 'Merino Wool Hoodie',
            'description' => 'Mid-weight merino hoodie, naturally odour-resistant, suitable year-round.',
            'price_pence' => 8500,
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
