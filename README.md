# Aura — Clothing Store

A full clothing store for the Egyptian market: Arabic (RTL) and English, sizes and colours per product, cash on delivery, customer accounts, and an admin dashboard. Laravel on the server, plain JavaScript in the browser, no build step.

[![View Live](https://img.shields.io/badge/View_Live-aura--clothing.infinityfreeapp.com-B23A2A?style=for-the-badge)](https://aura-clothing.infinityfreeapp.com)
[![View Source](https://img.shields.io/badge/View_Source-GitHub-17130F?style=for-the-badge&logo=github)](https://github.com/mahmoudnegm-dev/aura-clothing-store)

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white)
![Blade](https://img.shields.io/badge/Blade-templates-B23A2A)
![JavaScript](https://img.shields.io/badge/JavaScript-vanilla-F7DF1E?logo=javascript&logoColor=black)
![No build step](https://img.shields.io/badge/build_step-none-3F7D54)

---

## Screenshots

Real captures from the live site, stored in this repository under `docs/screenshots/`.

| Home | Shop |
| --- | --- |
| ![Home](docs/screenshots/home.png) | ![Shop](docs/screenshots/shop.png) |

| Product | FAQ |
| --- | --- |
| ![Product](docs/screenshots/product.png) | ![FAQ](docs/screenshots/faq.png) |

| Customer sign in | Admin sign in |
| --- | --- |
| ![Sign in](docs/screenshots/sign-in.png) | ![Admin](docs/screenshots/admin-login.png) |

The dashboard itself is not screenshotted: it sits behind the admin guard and holds customer data.

---

## What the store does

**Catalogue.** 40 products across 8 categories (t-shirts, shirts, hoodies, jackets, trousers, jeans, sportswear, accessories), 173 size/colour variants, EGP prices, stock per variant, SKU, material, and optional sale prices. Product artwork is generated for this repository by `tools/gen_images.py` and committed — no image is loaded from an external host.

**Storefront.** Home, shop with search + size/colour/price filters + sorting + pagination, category pages, product detail with gallery and per-variant stock, cart with coupon support, cash-on-delivery checkout, order confirmation, order tracking by number and phone, customer accounts with order history, wishlist, about, contact form and FAQ. Arabic and English are both complete; the layout flips direction with the language.

**Dashboard.** Products with image upload, categories, orders and statuses, coupons, customers, reviews moderation, reports and store settings.

## Stack

| Layer | Choice |
| --- | --- |
| Runtime | PHP 8.3 |
| Framework | Laravel 13 |
| Database | MySQL 8 (SQLite in tests) |
| Views | Blade, one hand-written stylesheet |
| Front end | Plain ES2020 JavaScript, Lenis for smooth scrolling (vendored, 13 KB) |
| Build | None — `public/` is served as-is |
| Hosting | InfinityFree free plan (shared PHP hosting) |

No React, no CSS framework, no bundler. GSAP was evaluated and removed: it cost about 70 KB for effects the platform APIs already cover.

## Project structure

```
app/
  Http/Controllers/Store/    storefront: home, products, cart, checkout, account, wishlist, contact
  Http/Controllers/Admin/    dashboard: products, categories, orders, coupons, customers, reviews, settings
  Models/                    Product, ProductVariant, ProductImage, Category, Order, OrderItem, Review, Wishlist, Coupon, ContactMessage, Setting
  Services/                  OrderService (totals + stock), ImageService (upload re-encoding)
database/
  migrations/                schema
  seeders/CatalogSeeder.php  loads database/data/catalog.json (idempotent by slug)
  data/catalog.json          the catalogue source of truth
docs/screenshots/            images used by this README
public/
  css/app.css                the design system
  js/app.js                  motion, cart, wishlist, filters, galleries
  images/                    generated product and category artwork
  vendor/lenis.min.js        vendored smooth scrolling
resources/
  views/store/               storefront pages
  views/admin/               dashboard pages
  lang/{ar,en}/shop.php      all interface strings
tools/                       image + catalogue generators, deploy helpers
tests/Feature/               feature tests
```

## Getting started

```bash
composer install
cp .env.example .env
php artisan key:generate

# set DB_* in .env, then
php artisan migrate --seed
php artisan db:seed --class=CatalogSeeder   # the 40-product catalogue
php artisan serve
```

The admin account is created by `DatabaseSeeder` only when `SHOP_ADMIN_EMAIL` and `SHOP_ADMIN_PASSWORD` are set in the environment. Nothing is hard-coded.

`CatalogSeeder` is idempotent (matched by slug); `--fresh` clears catalogue rows only, never customers or orders.

## Design system and motion

One stylesheet, `public/css/app.css`, holds the whole visual language: colour and type tokens, a display serif paired with a clean sans, pill buttons, cards, form controls, tables, empty states, skeletons and print styles. Every page composes those primitives instead of inventing local styles.

Motion is a thin layer in `public/js/app.js`: scroll reveals through `IntersectionObserver`, staggered card sequencing, image-first reveals on product and category cards, animated link underlines, a pointer parallax on the home hero, and optional smooth scrolling through Lenis.

- Every reveal is gated on `html.js-motion`, so the content is fully visible if JavaScript fails.
- `prefers-reduced-motion: reduce` disables reveals, the hero entrance and smooth scrolling.
- Only `opacity`, `transform` and `clip-path` are animated; parallax is pointer-only and off on small screens.

## Performance and accessibility

- No build step and no framework payload; the only third-party script is 13 KB.
- Product images are lazy-loaded with explicit `width`/`height` so nothing shifts while loading.
- Semantic landmarks, skip link, labelled form controls, visible focus states, `aria-pressed` on the wishlist toggle, and a full RTL layout.
- Verified with no horizontal overflow at 390 px, 768 px and 1440 px.

## Security

- Admin routes are protected by the `admin` guard plus a role check on the server; hiding a menu item is never the control.
- Customer pages (`/account`, `/account/orders`, `/wishlist`) require authentication; checkout posts require a valid session.
- Every form is CSRF-protected; login and register are rate limited.
- Prices and totals are recalculated on the server at checkout; the browser never supplies the amount charged.
- Uploaded images are re-encoded through GD, which normalises the file and strips embedded payloads.
- No credentials, keys or tokens are committed. `.env.example` holds placeholders only.

## Tests

```
php artisan test
# 64 passed (217 assertions)
```

Feature tests cover storefront pages, cart maths, checkout validation, order creation and stock movement, customer authentication, account pages, wishlist, the contact form, admin authorization (a signed-in customer gets 403 on admin routes) and language switching. There is no CI pipeline and no coverage badge — the numbers above are what `php artisan test` prints locally.

## Deployment

The live site runs on the InfinityFree free plan; the account root is the Laravel application and `htdocs` plays the role of `public`. Steps used for this deployment:

1. Upload changed files over FTP, verifying every file's byte count after transfer — this host regularly truncates uploads to zero bytes without returning an error (`tools/ftp_put.py`, `tools/upload.sh`).
2. Larger changes ship as a small zip extracted by a temporary token-guarded PHP script that is deleted straight after use.
3. Clear compiled views after any Blade change, otherwise the previous HTML keeps rendering.
4. Upload images as `<name>.jpg.txt` and rename them on the server: this FTP host replaces direct `.jpg`/`.png` uploads with a different file.

Deployment helpers live in `tools/`. They are development utilities, not part of the running application.

## Known limitations

- Payment is cash on delivery only.
- Product photos are generated illustrations, not photographs of real stock.
- Ratings appear only when a real customer leaves a review; there are no seeded reviews.
- Coupons exist in the data model and the cart, but there is no coupon management screen in the dashboard yet.
- The free hosting tier has no queue worker, so mail and other queued work runs synchronously or not at all.
- SKUs are truncated to twelve characters in the catalogue data.

## License

MIT. See the repository for the full text.

## Author

Built by **Eng. Mahmoud Negm**.
