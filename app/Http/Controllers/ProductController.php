<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Services\PricingEngine;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private readonly PricingEngine $pricing)
    {
    }

    public function index(): View
    {
        $products = Product::with('category')->orderBy('title')->get();

        return view('products.index', ['products' => $products]);
    }

    public function show(Product $product, Request $request): View
    {
        $customer = $this->resolveCustomer($request);
        $customers = Customer::orderBy('name')->get();

        return view('products.show', [
            'product' => $product->load('category'),
            'customer' => $customer,
            'customers' => $customers,
            'breakdown' => $this->pricing->priceFor($product, $customer),
        ]);
    }

    /**
     * JSON endpoint used by the product page's customer selector to refresh
     * the price live without a full page reload.
     */
    public function price(Product $product, Request $request): JsonResponse
    {
        $customer = $this->resolveCustomer($request);

        return response()->json($this->pricing->priceFor($product, $customer)->toArray());
    }

    private function resolveCustomer(Request $request): ?Customer
    {
        $id = $request->query('customer');

        return $id ? Customer::find($id) : null;
    }
}
