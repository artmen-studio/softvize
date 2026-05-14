<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Product Inventory')</title>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            margin: 0;
            background: #f5f5f7;
            colour: #1d1d1f;
            color: #1d1d1f;
        }
        .container { max-width: 960px; margin: 0 auto; padding: 2rem 1.5rem; }
        header { background: #fff; border-bottom: 1px solid #e5e5ea; }
        header .container { padding: 1rem 1.5rem; }
        header h1 { margin: 0; font-size: 1.25rem; }
        header a { colour: inherit; color: inherit; text-decoration: none; }
        .grid { display: grid; gap: 1rem; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); }
        .card {
            background: #fff;
            border-radius: 12px;
            padding: 1.25rem;
            border: 1px solid #e5e5ea;
            transition: border-color 0.15s;
        }
        .card:hover { border-color: #007aff; }
        .card a { color: inherit; text-decoration: none; }
        .card h3 { margin: 0 0 0.25rem; font-size: 1.05rem; }
        .card .category { color: #86868b; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.04em; }
        .card .price { margin-top: 0.75rem; font-weight: 600; font-size: 1.1rem; }
        .product-detail {
            background: #fff;
            border-radius: 12px;
            padding: 2rem;
            border: 1px solid #e5e5ea;
        }
        .product-detail .category { color: #86868b; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 0.5rem; }
        .product-detail h2 { margin: 0 0 1rem; font-size: 1.75rem; }
        .product-detail .description { color: #424245; line-height: 1.6; margin-bottom: 2rem; }
        .pricing-panel {
            background: #fafafa;
            border-radius: 8px;
            padding: 1.25rem;
            border: 1px solid #e5e5ea;
        }
        .pricing-panel label { display: block; font-size: 0.85rem; color: #86868b; margin-bottom: 0.5rem; }
        .pricing-panel select {
            width: 100%;
            padding: 0.6rem 0.8rem;
            border-radius: 6px;
            border: 1px solid #d2d2d7;
            background: #fff;
            font-size: 0.95rem;
        }
        .price-row { display: flex; justify-content: space-between; align-items: baseline; margin-top: 1.25rem; }
        .price-row .base { color: #86868b; text-decoration: line-through; }
        .price-row .final { font-size: 2rem; font-weight: 700; }
        .applied-list { list-style: none; padding: 0; margin: 1rem 0 0; }
        .applied-list li {
            display: flex; justify-content: space-between;
            padding: 0.5rem 0;
            border-top: 1px dashed #e5e5ea;
            font-size: 0.9rem;
        }
        .applied-list li .saving { color: #34c759; font-weight: 600; }
        .back-link { display: inline-block; margin-bottom: 1rem; color: #007aff; text-decoration: none; font-size: 0.9rem; }
        .back-link:hover { text-decoration: underline; }
        .muted { color: #86868b; font-size: 0.85rem; }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1><a href="{{ route('products.index') }}">Product Inventory</a></h1>
        </div>
    </header>
    <main class="container">
        @yield('content')
    </main>
</body>
</html>
