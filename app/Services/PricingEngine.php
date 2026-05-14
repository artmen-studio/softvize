<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Discount;
use App\Models\Product;
use App\Support\PriceBreakdown;
use Illuminate\Support\Collection;

/**
 * Resolves the final price of a Product, optionally for a given Customer, by
 * gathering every active polymorphic Discount that applies and stacking them
 * in a predictable order. Discounts are applied to a running pence total so
 * each percentage discount stacks against the post-previous-discount price.
 */
class PricingEngine
{
    public function priceFor(Product $product, ?Customer $customer = null): PriceBreakdown
    {
        $base = (int) $product->price_pence;
        $running = $base;
        $applied = [];

        foreach ($this->gatherDiscounts($product, $customer) as $discount) {
            $subtract = $discount->applyTo($running);

            if ($subtract <= 0) {
                continue;
            }

            $running -= $subtract;

            $applied[] = [
                'label' => $discount->label,
                'type' => $discount->type,
                'amount_pence' => $subtract,
            ];
        }

        return new PriceBreakdown($base, $running, $applied);
    }

    /**
     * Collect all discounts that should apply, in order: product-specific first,
     * then category, then customer. The order is deliberate so item-specific
     * rules apply before the broad customer-wide cut.
     *
     * @return Collection<int, Discount>
     */
    protected function gatherDiscounts(Product $product, ?Customer $customer): Collection
    {
        $product->loadMissing(['discounts', 'category.discounts']);

        $discounts = collect()
            ->merge($product->discounts)
            ->merge($product->category?->discounts ?? collect());

        if ($customer) {
            $customer->loadMissing('discounts');
            $discounts = $discounts->merge($customer->discounts);
        }

        return $discounts->filter(fn (Discount $d) => $d->is_active)->values();
    }
}
