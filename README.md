# Product Inventory with Pricing Engine

A small Laravel application that demonstrates a product inventory and a basic
pricing engine. The pricing engine applies discount rules attached to products,
categories, and customers through a single polymorphic `Discount` model.

## Requirements

- PHP 8.3 or later
- Composer 2.x
- SQLite (bundled with PHP — nothing extra to install)

No Node or npm is required: the front-end uses Alpine.js via CDN.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Then open <http://127.0.0.1:8000>.

Pick any product and use the **Pricing for** dropdown to switch between a guest,
a standard customer, and a loyalty member — the final price recalculates live
through a JSON endpoint.

## Tests

```bash
php artisan test
```

The pricing engine has a dedicated feature test suite at
`tests/Feature/PricingEngineTest.php` covering stacking order, inactive
discounts, fixed-amount caps, and integer-division rounding.

## Architecture

- `app/Models/Discount.php` — polymorphic discount; supports `percentage`
  (basis points) and `fixed` (pence) types.
- `app/Models/Category.php`, `Product.php`, `Customer.php` — each declares
  `morphMany(Discount::class, 'discountable')`.
- `app/Services/PricingEngine.php` — gathers active discounts for a product
  (and optionally a customer), applies them in order **product → category →
  customer**, and returns an immutable `PriceBreakdown`.
- `app/Support/PriceBreakdown.php` — value object holding the base price,
  final price, and the trail of applied discounts.
- `app/Http/Controllers/ProductController.php` — list, show, and a JSON
  `price` endpoint used by the Alpine.js component on the product page.

Prices are stored and computed in **pence (integer)** throughout to avoid
floating-point drift.

## On the Morphables choice

The brief specifically called out wanting to see polymorphic relationships in
action, so the discount system is built around a single `discounts` table with
a `morphs('discountable')` column. That means one schema and one engine handle:

- **Category** rules (e.g. *5% off all electronics*)
- **Product-specific** rules (e.g. *£2 launch discount on this book*)
- **Customer** rules (e.g. *10% off for loyalty members*)

Adding a new discount surface later — say seasonal discounts on a `Brand`
model — is just a `morphMany` on that model; nothing in the engine, the
migrations, or the UI needs to change. The discount-application logic itself
lives on the `Discount` model (`applyTo()`), so `PricingEngine` only has to
worry about *which* discounts apply and in *what order*, not the maths of any
individual rule.

## Example: discount stacking

A loyalty member viewing the £149.99 wireless headphones:

| Step | Running total | Rule |
|---|---|---|
| Base price | £149.99 | — |
| Category: 5% off electronics | £142.50 | -£7.49 |
| Customer: 10% loyalty | £128.25 | -£14.25 |
| **Final** | **£128.25** | **£21.74 saved** |

Percentages stack against the running total, not the original price, so order
matters. The engine applies product-specific rules first, then category, then
customer.
