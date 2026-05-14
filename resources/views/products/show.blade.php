@extends('layouts.app')

@section('title', $product->title)

@section('content')
    <a class="back-link" href="{{ route('products.index') }}">&larr; Back to products</a>

    <div class="product-detail"
         x-data="productPricing({
             priceUrl: '{{ route('products.price', $product) }}',
             initial: @js($breakdown->toArray()),
             initialCustomerId: '{{ $customer?->id }}',
         })">
        <div class="category">{{ $product->category->name }}</div>
        <h2>{{ $product->title }}</h2>
        <p class="description">{{ $product->description }}</p>

        <div class="pricing-panel">
            <label for="customer-select">Pricing for</label>
            <select id="customer-select" x-model="customerId" @change="refresh()">
                <option value="">Guest (no customer discount)</option>
                @foreach ($customers as $c)
                    <option value="{{ $c->id }}">
                        {{ $c->name }}@if ($c->is_special) (special){{ '' }}@endif
                    </option>
                @endforeach
            </select>

            <div class="price-row">
                <div x-show="breakdown.savings_pence > 0">
                    <div class="muted">List price</div>
                    <div class="base" x-text="breakdown.base_formatted"></div>
                </div>
                <div style="text-align:right; margin-left:auto;">
                    <div class="muted" x-text="breakdown.savings_pence > 0 ? 'You pay' : 'Price'"></div>
                    <div class="final" x-text="breakdown.final_formatted"></div>
                </div>
            </div>

            <template x-if="breakdown.applied_discounts.length > 0">
                <ul class="applied-list">
                    <template x-for="d in breakdown.applied_discounts" :key="d.label">
                        <li>
                            <span x-text="d.label"></span>
                            <span class="saving" x-text="'-£' + (d.amount_pence / 100).toFixed(2)"></span>
                        </li>
                    </template>
                    <li>
                        <strong>Total savings</strong>
                        <strong class="saving" x-text="breakdown.savings_formatted"></strong>
                    </li>
                </ul>
            </template>

            <template x-if="breakdown.applied_discounts.length === 0">
                <p class="muted" style="margin-top:1rem;">No discounts apply.</p>
            </template>
        </div>
    </div>

    <script>
        function productPricing({ priceUrl, initial, initialCustomerId }) {
            return {
                priceUrl,
                customerId: initialCustomerId || '',
                breakdown: initial,
                async refresh() {
                    const url = this.customerId
                        ? `${this.priceUrl}?customer=${encodeURIComponent(this.customerId)}`
                        : this.priceUrl;
                    const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                    if (res.ok) {
                        this.breakdown = await res.json();
                    }
                },
            };
        }
    </script>
@endsection
