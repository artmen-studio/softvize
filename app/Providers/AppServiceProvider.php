<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Store short aliases in the `discountable_type` column instead of full
        // class names, so renaming or moving a model namespace doesn't break
        // existing rows. enforceMorphMap also throws if an unmapped class
        // sneaks in, which catches typos early.
        Relation::enforceMorphMap([
            'category' => Category::class,
            'product' => Product::class,
            'customer' => Customer::class,
        ]);
    }
}
