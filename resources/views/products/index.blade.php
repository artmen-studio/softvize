@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <h2 style="margin-top:0;">Products</h2>
    <p class="muted">Select a product to view its details and apply discounts.</p>

    <div class="grid">
        @foreach ($products as $product)
            <div class="card">
                <a href="{{ route('products.show', $product) }}">
                    <div class="category">{{ $product->category->name }}</div>
                    <h3>{{ $product->title }}</h3>
                    <div class="price">£{{ number_format($product->price_pence / 100, 2) }}</div>
                </a>
            </div>
        @endforeach
    </div>
@endsection
