# Aura — Clothing Store (Laravel)

A clothing store for the Egyptian market: Arabic (RTL) and English, sizes and colours per product, cash on delivery, a customer account area, and an admin dashboard. Built with Laravel and plain JavaScript — no React, no CSS framework.

**Live site:** https://aura-clothing.infinityfreeapp.com

The live site runs on free hosting (InfinityFree). Orders placed there are written to the store database. Payment is cash on delivery only; no card data is collected or stored.

---

## What is in the store

**Catalogue:** 40 products across 8 categories (t-shirts, shirts, hoodies, jackets, trousers, jeans, sportswear, accessories), 173 size/colour variants, EGP prices, stock per variant, SKU, material, and optional sale prices. Product photography is illustrated artwork generated for this repository (`tools/gen_images.py`) — every image file is committed, nothing is loaded from an external host.

**Pages**

| Page | Route | Notes |
| --- | --- | --- |
| Home | `/` | Hero, category strip, new arrivals, featured pieces, editorial sections |
| Shop | `/shop` | Search, size, colour, price range, sort, pagination; filters collapse behind a toggle on mobile |
| Categories | `/categories` | Category index |
| Category | `/category/{slug}` | Same listing, scoped to one category |
| Product | `/product/{slug}` | Gallery, size and colour pickers, stock, quantity, wishlist, reviews, related products |
| Cart | `/cart` | Quantity updates, stock-aware limits, coupon field |
| Checkout | `/checkout` | Name, phone, governorate, city, address, notes, cash on delivery |
| Order confirmation | `/order/{number}` | Order summary and status |
| Order tracking | `/track` | Look up an order by number and phone |
| Login / Register | `/login`, `/register` | Customer accounts |
| My account | `/account` | Profile, password change, recent orders |
| My orders | `/account/orders` | Order history for the signed-in customer |
| Wishlist | `/wishlist` | Saved products; toggle works with or without JavaScript |
| About / Contact / FAQ | `/about`, `/contact`, `/faq` | Contact form is stored in the database and read in the dashboard |

Arabic and English are both complete; the layout switches direction with the language.

## Design and motion

A single design system lives in `public/css/app.css`: colour and type tokens, a display serif paired with a clean sans, pill buttons, cards, form controls, tables, empty states, skeletons and print styles. Each page composes those primitives rather than inventing local styles.

Motion is a thin layer on top, not a library: `public/js/app.js` adds scroll reveals through `IntersectionObserver`, staggered card sequencing, an image-first reveal on product and category cards, animated link underlines, a pointer parallax on the home hero, and optional smooth scrolling through Lenis (`public/vendor/lenis.min.js`, 13 KB, vendored — no CDN dependency).

Rules the motion follows:

- Every reveal is gated on `html.js-motion`, so content is fully visible if JavaScript fails.
- `prefers-reduced-motion: reduce` turns off reveals, the hero entrance and smooth scrolling.
- Only `opacity`, `transform` and `clip-path` are animated; the parallax is pointer-only and disabled on small screens.
- GSAP was evaluated and removed: it added ~70 KB for effects the platform APIs already cover.

## Stack

- Laravel 13 (PHP 8.3), MySQL
- Blade templates, plain ES2020 JavaScript, one hand-written stylesheet
- Lenis for smooth scrolling (vendored)
- No build step: assets are served directly from `public/`

## Running locally

```bash
composer install
cp .env.example .env
php artisan key:generate
# set DB_* in .env, then:
php artisan migrate --seed
php artisan serve
```

`php artisan db:seed --class=CatalogSeeder` loads the catalogue (idempotent by slug; `--fresh` clears catalogue rows only).

## Tests

```
php artisan test
# 64 passed (217 assertions)
```

Feature tests cover the storefront pages, cart maths, checkout validation, order creation and stock movement, customer authentication, account pages, wishlist, contact form, admin authorization (a signed-in customer gets 403 on admin routes), and language switching. There is no CI pipeline and no coverage badge — the numbers above are what `php artisan test` prints locally.

## Security notes

- Admin routes are protected by the `admin` guard and a role check on the server; hiding a menu item is never the control.
- Customer routes (`/account`, `/wishlist`, checkout submission) require authentication or a valid session.
- All forms are CSRF-protected; login and register are rate limited.
- No credentials, API keys or tokens are committed. `.env.example` holds placeholders only; the real `.env` stays on the server.
- Dashboard credentials are held by the store owner and are not published in this repository or its documentation.
- Prices and totals are recalculated on the server at checkout; the browser never supplies the amount charged.

## Deployment (InfinityFree, free plan)

The account root is the Laravel application; `htdocs` plays the role of `public`. Deploy steps used here:

1. Upload changed files over FTP (`ftpupload.net`, root `/htdocs`). Every uploaded file's byte count is verified after transfer — this host regularly truncates uploads to zero bytes without returning an error.
2. Larger changes ship as a small zip of the changed files, extracted by a temporary PHP script with a token, which is deleted right after use.
3. After any Blade change, compiled views are cleared (`view:clear`), otherwise the previous HTML keeps rendering.
4. Images must be uploaded as `<name>.jpg.txt` and renamed on the server: this FTP host replaces direct `.jpg`/`.png` uploads with a different file.

## Known limitations

- Payment is cash on delivery only.
- Product photos are generated illustrations, not photographs of real stock.
- Ratings appear only when a real customer leaves a review; no seeded reviews.
- The free hosting tier has no queue worker, so mail and other queued work runs synchronously or not at all.
- Coupons exist in the data model and cart, but no coupon management screen is built in the dashboard yet.

---

## ملخص بالعربي

متجر ملابس كامل مبني بـLaravel: 40 منتج في 8 أقسام، مقاسات وألوان ومخزون لكل منتج، أسعار بالجنيه المصري، دفع عند الاستلام، عربي (RTL) وإنجليزي، وحساب عميل فيه أوردراته والمفضلة.

- الصفحات: الرئيسية، شوب (بحث وفلاتر وترتيب)، الأقسام، صفحة المنتج، السلة، الشيك أوت، تأكيد الأوردر، تتبع الأوردر، تسجيل الدخول/حساب جديد، حسابي، أوردراتي، المفضلة، من نحن، اتصل بنا، الأسئلة الشائعة.
- التصميم: نظام تصميم واحد في `public/css/app.css` + طبقة موشن صغيرة في `public/js/app.js` (ظهور عند التمرير، تسلسل للكروت، صورة قبل النص، خطوط متحركة للينكات، Lenis للسكرول الناعم)، بتحترم `prefers-reduced-motion` وبتحافظ على ظهور المحتوى لو الجافاسكريبت وقع.
- الأسعار والإجماليات بتتحسب على السيرفر، والدفع كاش عند الاستلام بس.
- مفيش أي أسرار في الريبو، وبيانات الدخول للوحة التحكم مع صاحب المتجر.
- التستات: `php artisan test` → 64 اختبار ناجح.
