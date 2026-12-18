# Aura Store — Clothing E-commerce (Laravel)

A complete, production-shaped online clothing store: storefront + admin dashboard, Arabic (RTL) and English, cash on delivery, sizes and colours per product, and a real database.

**Live demo:** http://aura-store.atwebpages.com

> **Demo notice:** the live copy runs over plain HTTP because the free hosting plan does not include an SSL certificate. Treat it as a UI demo only: do not enter real passwords, orders, addresses or customer data there. The dashboard login lives at `/admin/login` on that host.
>
> **The live catalog is intentionally empty:** no demo products, prices or orders. Add real products from the admin dashboard.

---

## متجر ملابس كامل (Laravel)

متجر إلكتروني كامل — واجهة متجر + لوحة تحكم — عربي (RTL) وإنجليزي، دفع عند الاستلام، مقاسات وألوان لكل منتج، وقاعدة بيانات حقيقية.

- **النسخة الحية ديمو على HTTP** (الخطة المجانية مفيهاش شهادة SSL): متسجلش فيها بيانات حقيقية — باسوردات، أوردرات، عناوين، أو بيانات عملاء — لحد ما يتم تفعيل HTTPS.
- **الكتالوج على الموقع الحي فاضي بالقصد:** مفيش منتجات أو أسعار أو أوردرات وهمية. ضيف منتجاتك الحقيقية من لوحة التحكم.

---

## Features

### Storefront
- Home page with hero, categories, new arrivals, featured pieces, and real customer reviews.
- Category pages and a full shop page with search, size filter, colour filter, price range and sorting.
- Product page: image gallery, price and discount badge, size chips, colour swatches, per-variant stock, quantity picker, related products.
- Cart: quantity updates, stock-aware limits, coupon codes (percentage or fixed, with minimum order, usage limits and expiry).
- Checkout: guest checkout with name, phone, governorate, city, address and notes; **cash on delivery** only.
- Order confirmation page with a status timeline, plus order tracking by order number + phone number.
- Product reviews: submitted by customers, published after admin approval, marked "verified purchase" when the reviewer bought the item.
- Arabic (RTL) / English toggle, mobile-first responsive design, SEO meta tags.

### Admin dashboard (`/admin`)
- Dashboard with today's orders and revenue, pending orders, total revenue, products, pending reviews, low-stock list and best sellers — all from real data.
- Products: bilingual names and descriptions, category, SKU, price and compare-at price, images (multiple, re-encoded on upload), and a sizes × colours variant grid with stock and price adjustment per variant.
- Categories: bilingual, image, ordering, visibility.
- Orders: list with filters and search, order detail, status changes (pending → confirmed → shipped → delivered / cancelled) with a status history, and automatic restock when an order is cancelled.
- Coupons, customers (derived from orders), review moderation, reports (daily sales chart, top products, orders by status, low stock).
- Store settings: store name, tagline, about text, phone, WhatsApp, email, address, currency symbol, shipping cost, free-shipping threshold, social links.

## Tech stack
- **Laravel 13** (PHP 8.3+), Blade templates, no JS build step.
- **MySQL** in production (SQLite for local development and tests).
- Hand-written CSS (`public/css/app.css`, `public/css/admin.css`) and vanilla JS (`public/js/app.js`, `public/js/admin.js`).
- Google Fonts (Cairo for Arabic, Manrope/Instrument Serif for Latin).

## Security
- CSRF protection on every form; Blade auto-escaping everywhere.
- Validation on all input (server-side), including Egyptian mobile-number format for orders.
- Login throttling (5 attempts / minute) plus per-account rate limiting; tracking endpoint rate-limited.
- Admin area behind `auth` + `is_admin` middleware; guests are redirected to the admin login.
- Uploaded images are validated, re-encoded with GD (strips embedded payloads) and stored under `public/uploads`.
- `.env`, `vendor/`, `storage/`, `composer.json` and other internals are blocked from the web root by `.htaccess`.

## Project structure (the parts that matter)
```
app/Http/Controllers/Store/    storefront controllers
app/Http/Controllers/Admin/    dashboard controllers
app/Models/                    Product, ProductVariant, Category, Order, OrderItem, Coupon, Review, Setting
app/Support/Cart.php           session cart, coupons and totals
app/Services/OrderService.php  transactional order placement + stock handling
app/Services/ImageService.php  validated image re-encoding
resources/views/store/         storefront views
resources/views/admin/         dashboard views
resources/lang/{ar,en}/        all UI strings
database/migrations/           schema
tests/Feature/                 automated tests
```

## Local setup
```bash
composer install
cp .env.example .env
php artisan key:generate

# SQLite (default)
touch database/database.sqlite
php artisan migrate --seed

php artisan serve
```
Set `SHOP_ADMIN_EMAIL`, `SHOP_ADMIN_PASSWORD` and `SHOP_ADMIN_NAME` in `.env` before running `php artisan db:seed` to create the dashboard account.

The seeder also creates three starter categories (Men / Women / Kids) and default store settings. It never creates products.

## Tests
```bash
php artisan test
```
50 feature tests / 159 assertions covering the storefront, cart, coupons, checkout, order tracking, review moderation, admin CRUD, order status changes, authorization and XSS escaping.

## Deployment notes

**HTTPS is required before real use.** The current live copy is a demo on HTTP because the free hosting tier has no SSL. Before real customers or real admin use, move it to a host with a free certificate (or a custom domain with Let's Encrypt) and set `APP_URL` to the https address.
- Point the web root at `public/` if you can. On shared hosting where the document root is fixed, the included root `.htaccess` rewrites every request into `public/`.
- `storage/` and `bootstrap/cache/` must be writable by PHP.
- Production `.env` needs `APP_ENV=production`, `APP_DEBUG=false`, a real `APP_KEY`, and MySQL credentials.

## License
MIT
