# CLAUDE.md

## Project
Build a **premium e-commerce website** for **Waterlift Energy Limited**, a Nairobi-based supplier of water and energy solutions.

The website must feel **clean, trustworthy, and product-forward**, with a tone that blends technical authority with accessibility. Product browsing should feel as smooth and confident as leading East African e-commerce platforms. The site is optimised from day one for **Google advertising compliance** — including Google Tag Manager (GTM), Google Merchant Center (GMC), Google Ads (GAds), and Google Analytics 4 (GA4).

---

## Core Objective
Build a fully functional, SEO-optimised, Google-compliant e-commerce site that:
- Showcases and sells all water and energy products online
- Supports **direct-purchase for every product** (Add to Cart → PesaPal checkout)
- Feeds accurate product data to Google Merchant Center
- Tracks all user journeys accurately through GA4 + GTM
- Converts Google Ads traffic profitably

---

## Tech Stack
- **Backend**: Laravel 11 (PHP 8.3+)
- **Frontend**: Laravel Blade + Livewire 3 + Tailwind CSS v3
- **Database**: MySQL 8+
- **Interactivity**: Livewire 3 for cart, filters; Alpine.js for micro-interactions
- **Styling**: Tailwind CSS (utility-first, no Bootstrap)
- **Icons**: Heroicons or custom SVG icons
- **Animations**: Tailwind transitions + minimal CSS reveal effects
- **Forms**: Livewire + Laravel validation + MySQL persistence
- **Payment**: PesaPal payment gateway (REST API v3)
- **Image handling**: Laravel storage + Intervention Image for resizing/optimisation
- **Queue**: Laravel Queue (database driver) for email notifications and GMC feed generation
- **Search**: Laravel Scout + database driver (upgrade to Meilisearch later if needed)

Do NOT use:
- Vue.js, React, or any SPA framework
- Inertia.js (not needed with Blade + Livewire)
- Bootstrap
- jQuery (unless a third-party library requires it)
- Unnecessary packages — keep composer.json lean

---

## Implementation Principles
1. **Server-side rendering is mandatory** — all product pages must be fully rendered HTML for Google crawlers and Shopping feed indexing.
2. Livewire components should be used for interactive elements: cart, quantity updates, product filters.
3. Alpine.js (`x-data`, `x-show`, `x-transition`) handles UI micro-interactions only.
4. All Google tracking (GTM dataLayer pushes) must fire with correct product data — never with empty or null values.
5. All products in every category are purchasable directly. Every product has a defined price in the database.
6. PesaPal integration must be server-side: generate order reference → redirect → verify callback. Never trust client-side payment status.
7. Every form submission must be validated on the server. Livewire `validate()` calls are not a substitute for backend validation.
8. GMC product feed must be auto-generated and accessible at `/feed/google-shopping.xml`. All active products are included.
9. Do not fabricate product specs, fake reviews, invented pricing, or fake stock counts.
10. Design for mobile-first; the majority of East African e-commerce traffic is mobile.

---

## Brand Identity

### Company
**Waterlift Energy Limited**

### Brand Colors
- **Primary (Deep Indigo)**: `#262261`
- **Accent (Vibrant Orange)**: `#ee7f23`
- **White**: `#FFFFFF`
- **Light Gray (backgrounds)**: `#F5F5F5`
- **Dark Gray (text)**: `#1A1A2E`
- **Muted Text**: `#6B7280`
- **Success Green**: `#16A34A`
- **Border Gray**: `#E5E7EB`

### Typography
- **Headings**: Inter or Poppins (bold weight, clean geometric sans-serif)
- **Body**: Inter or system-ui stack
- Keep spacing generous; the site should feel uncluttered and technical-confident

### Tone
- Clear and informative
- Technically credible without being jargon-heavy
- Friendly and accessible to homeowners, contractors, and commercial buyers
- Avoid overly promotional superlatives; let product specs do the talking

---

## Product Catalog

### Product Categories
1. **Elevated Towers** — steel water storage towers; sold by model with defined pricing
2. **Solar Water Heaters** — residential and commercial; sold by model/size with defined pricing
3. **Heatpumps** — standard models with defined pricing
4. **Booster Pumps** — standard models with defined pricing
5. *(Future)* Additional water/energy products — architecture must support expansion

### Purchase Flow
All products follow the same flow: **Add to Cart → Checkout → PesaPal payment**.

Solar Water Heaters are listed as individual SKUs per model and size, each with an explicit price. There is no quote-only flow — every product on the site has a price and can be ordered online.

---

## Required Pages

### 1. Homepage (`/`)
Purpose: Product discovery and brand introduction.

Sections:
- **Hero**: Full-width banner with brand tagline, primary CTA ("Shop Now")
- **Category Navigation**: Prominent cards for each product category
- **Elevated Towers Carousel**: Horizontal scroll/carousel showcasing tower models with image, name, price, and "Add to Cart" CTA
- **Featured Products Grid**: Heatpumps, Booster Pumps, and Solar Water Heaters with price and "Add to Cart" — Jumia-style card layout
- **Why Waterlift**: 3–4 trust signals (installation support, warranty, Kenya-based, etc.)
- **Brands / Certifications**: Placeholder logo bar (leave empty until real content provided)
- **Newsletter signup**: Email capture form (stores to `newsletter_subscribers`)
- **Footer**

### 2. Product Listing Page (`/products`, `/products/{category}`)
Purpose: Browse all products or filter by category.

Inspired by Jumia.co.ke listing pages:
- **Sidebar filters** (desktop) / **filter sheet** (mobile): category, price range, brand, availability
- **Sort controls**: Price low-high, high-low, newest, relevance
- **Product grid**: 2 columns mobile, 3 tablet, 4 desktop
- Each product card shows:
  - Product image (lazy-loaded)
  - Product name
  - Price
  - "Add to Cart" button
  - Stock badge ("In Stock" / "Made to Order" / "Out of Stock")
- Livewire-powered filtering (no full page reload)
- Pagination

### 3. Product Detail Page (`/products/{category}/{slug}`)
Purpose: Full product information and conversion.

Sections:
- Image gallery (main image + thumbnails)
- Product name, SKU, price
- Short description
- Key specifications table
- Quantity selector + Add to Cart button
- Full description / features tabs
- Related products

GTM events required on this page:
- `view_item` — fires on page load with full product data

### 4. Cart (`/cart`)
Purpose: Review items before checkout.

- Line items with image, name, quantity selector, subtotal
- Remove item
- Order summary sidebar
- Proceed to Checkout CTA
- Livewire-powered quantity updates

GTM events:
- `view_cart` on page load
- `remove_from_cart` on item removal
- `begin_checkout` on clicking "Proceed to Checkout"

### 5. Checkout (`/checkout`)
Purpose: Collect customer details and process PesaPal payment.

Steps:
1. Customer details (name, email, phone, county/address)
2. Order summary review
3. "Pay with PesaPal" button → PesaPal hosted payment page

After PesaPal callback (IPN):
- Verify payment server-side
- Create `order` record with `status = paid`
- Send confirmation email (queued)
- Redirect to Order Confirmation page

GTM events:
- `add_shipping_info` after address entry
- `add_payment_info` before PesaPal redirect
- `purchase` fired server-side via Measurement Protocol after successful payment verification

### 6. Order Confirmation (`/orders/{reference}/confirmation`)
- Thank you message
- Order reference number
- Summary of items ordered
- Estimated delivery note
- Link to continue shopping

### 7. About Us (`/about`)
- Company story and mission
- Kenya-based positioning
- What we supply and install
- Service coverage (counties / regions)

### 8. Contact (`/contact`)
- Office address and phone
- Contact form (saves to `contact_submissions`)
- Google Maps embed placeholder

### 9. Privacy Policy (`/privacy-policy`)
**Required for Google Ads and GMC compliance.**
- Data collection disclosure
- Cookie policy
- GTM/GA4 usage disclosure
- PesaPal data handling

### 10. Terms & Conditions (`/terms`)
- Purchase terms
- Returns and warranty policy
- PesaPal payment terms

---

## Google Compliance Architecture

### Google Tag Manager (GTM)

**Implementation:**
- GTM container code in `<head>` (via Blade layout)
- GTM noscript iframe immediately after `<body>` tag
- Container ID stored in `.env` as `GTM_CONTAINER_ID`

**DataLayer Initialisation (every page):**
```blade
<script>
window.dataLayer = window.dataLayer || [];
dataLayer.push({
    'pageType': '{{ $pageType }}',
    'pageName': '{{ $pageName }}',
});
</script>
```

**Required DataLayer Events:**

| Event | Where Fired | Method |
|---|---|---|
| `view_item_list` | Product listing page | Client-side (Blade) |
| `view_item` | Product detail page | Client-side (Blade) |
| `add_to_cart` | Cart add action | Livewire → JS event |
| `remove_from_cart` | Cart remove action | Livewire → JS event |
| `view_cart` | Cart page | Client-side (Blade) |
| `begin_checkout` | Checkout CTA click | Client-side (Blade) |
| `add_shipping_info` | Address step complete | Livewire → JS event |
| `add_payment_info` | Before PesaPal redirect | Client-side (Blade) |
| `purchase` | Post-payment confirmation | **Server-side via Measurement Protocol** |

**Important:** Always push `{ ecommerce: null }` before any ecommerce event to clear stale data.

**Product Object Structure (used in all item events):**
```javascript
{
    item_id: '{{ $product->sku }}',
    item_name: '{{ $product->name }}',
    item_brand: '{{ $product->brand }}',
    item_category: '{{ $product->category->name }}',
    price: {{ $product->price }},
    quantity: 1,
    currency: 'KES'
}
```

### Google Analytics 4 (GA4)
- Connected through GTM (recommended)
- GA4 Measurement ID stored in `.env` as `GA4_MEASUREMENT_ID`
- Enable Enhanced Measurement in GA4 dashboard (scroll depth, outbound links, site search)
- Set up GA4 Ecommerce reports (Monetisation section)
- GA4 API secret stored in `.env` as `GA4_API_SECRET` (for Measurement Protocol server-side calls)

### Measurement Protocol (Server-Side Purchase Events)
After PesaPal payment verification in `OrderController`:
- Fire `purchase` event via GA4 Measurement Protocol
- Use `transaction_id` = PesaPal order reference
- Include full `items` array from order line items
- This prevents event loss from page abandonment after redirect

```php
// In OrderController@handleCallback
$this->ga4->sendPurchaseEvent(
    transactionId: $order->reference,
    value: $order->total,
    currency: 'KES',
    items: $order->items->toGa4Array()
);
```

### Google Merchant Center (GMC)

**Product Feed:**
- Auto-generated XML feed at `/feed/google-shopping.xml`
- Regenerated daily via Laravel Scheduled Command (`php artisan feed:generate`)
- Feed includes all `is_active = true` products
- Cache feed output for 24 hours

**Required Feed Attributes (per product):**
- `g:id` — product SKU
- `g:title` — product name
- `g:description` — product description (min 150 chars)
- `g:link` — full canonical product URL
- `g:image_link` — full primary image URL (min 800×800px)
- `g:price` — price with KES currency (`2500 KES`)
- `g:availability` — `in stock` / `out of stock` / `preorder`
- `g:condition` — `new`
- `g:brand` — product brand
- `g:mpn` — manufacturer part number (required if no GTIN)
- `g:product_type` — category path (e.g. `Water & Energy > Heatpumps`)
- `g:shipping` — Kenya shipping details

**Structured Data (JSON-LD):**
Every product detail page must include Product schema:
```json
{
    "@context": "https://schema.org",
    "@type": "Product",
    "name": "...",
    "sku": "...",
    "brand": { "@type": "Brand", "name": "..." },
    "offers": {
        "@type": "Offer",
        "priceCurrency": "KES",
        "price": "...",
        "availability": "https://schema.org/InStock"
    }
}
```

### Google Ads (GAds)
- Connect GAds to GA4 (import Key Events as conversions)
- Primary conversion: `purchase`
- Secondary conversion: `begin_checkout`
- Enable Enhanced Conversions (pass hashed email on purchase events)
- Dynamic Remarketing: use GMC-linked product IDs in dataLayer for retargeting

### Cookie Consent (GDPR / Kenya Data Protection Act Compliance)
- Implement a cookie consent banner before GTM fires any tracking tags
- GTM should use Consent Mode v2
- `.env` flag to disable tracking in local/staging environments
- Privacy Policy page must disclose all tracking

---

## Frontend Architecture

```
resources/
  views/
    layouts/
      app.blade.php          (main layout — GTM, meta, nav, footer)
      minimal.blade.php      (checkout/order pages — reduced chrome)
    components/
      product-card.blade.php
      category-card.blade.php
      breadcrumb.blade.php
      alert.blade.php
      pagination.blade.php
    pages/
      home.blade.php
      about.blade.php
      contact.blade.php
      privacy-policy.blade.php
      terms.blade.php
    products/
      index.blade.php
      show.blade.php
    cart/
      index.blade.php
    checkout/
      index.blade.php
      confirmation.blade.php
  livewire/
    product-filter.blade.php
    add-to-cart-button.blade.php
    cart-icon.blade.php
    cart-page.blade.php
    checkout-form.blade.php
    newsletter-form.blade.php

app/
  Livewire/
    ProductFilter.php
    AddToCartButton.php
    CartIcon.php
    CartPage.php
    CheckoutForm.php
    NewsletterForm.php

resources/
  css/
    app.css                  (Tailwind imports + custom CSS)
  js/
    app.js                   (Alpine.js, Livewire bootstrap, dataLayer helpers)
    gtm-events.js            (dataLayer push helper functions)
```

### Frontend Standards
- Tailwind utility classes first; extract components with `@apply` only when a pattern repeats 5+ times
- All images use `loading="lazy"` except above-the-fold hero images
- Product images use `srcset` for responsive sizes
- Mobile-first breakpoints: `sm:`, `md:`, `lg:`, `xl:`
- Carousel on homepage uses pure CSS scroll-snap or a lightweight vanilla JS library (no jQuery plugin)
- No inline `style=""` attributes; all styles via Tailwind or `app.css`

---

## Backend Architecture

```
app/
  Http/
    Controllers/
      ProductController.php
      CartController.php
      CheckoutController.php
      OrderController.php       (handles PesaPal callback)
      ContactController.php
      FeedController.php        (serves GMC XML feed)
  Livewire/
    (see above)
  Models/
    Product.php
    Category.php
    Cart.php
    CartItem.php
    Order.php
    OrderItem.php
    ContactSubmission.php
    NewsletterSubscriber.php
  Services/
    PesaPalService.php          (PesaPal REST API v3 wrapper)
    Ga4MeasurementProtocol.php  (server-side GA4 events)
    GmcFeedGenerator.php        (Google Merchant Center XML feed)
    CartService.php
  Console/
    Commands/
      GenerateGmcFeed.php       (scheduled daily)
  Mail/
    OrderConfirmation.php

config/
  pesapal.php
  gtm.php
  ga4.php

routes/
  web.php
  api.php                       (for PesaPal IPN callback)
```

### Backend Standards
- Use Laravel's service container and dependency injection
- Repository pattern is **not** required — use Eloquent directly for this scale
- All payments verified server-side before order status is updated
- No sensitive keys in source code — `.env` only
- Use Laravel's built-in `encrypt()` for any stored sensitive fields
- Queue email notifications (use database queue driver for simplicity)
- Rate-limit contact form (Laravel `throttle` middleware)
- PesaPal IPN endpoint must be excluded from CSRF protection (add to `VerifyCsrfToken` exceptions)

---

## Database Schema

### `categories`
- id
- name
- slug
- description
- image_path
- sort_order
- created_at, updated_at

### `products`
- id
- category_id (FK)
- name
- slug
- sku (unique)
- brand
- short_description
- description (longtext)
- price (decimal 10,2)
- stock_status (enum: in_stock, out_of_stock, made_to_order)
- stock_quantity (nullable int)
- primary_image_path
- is_featured (boolean)
- is_active (boolean)
- meta_title
- meta_description
- sort_order
- created_at, updated_at

### `product_images`
- id
- product_id (FK)
- image_path
- alt_text
- sort_order

### `product_specifications`
- id
- product_id (FK)
- spec_key
- spec_value
- sort_order

### `carts`
- id
- session_id (index)
- user_id (nullable FK)
- created_at, updated_at

### `cart_items`
- id
- cart_id (FK)
- product_id (FK)
- quantity
- unit_price (snapshot at time of add)
- created_at, updated_at

### `orders`
- id
- reference (unique — used as transaction_id in GTM/GA4)
- customer_name
- customer_email
- customer_phone
- shipping_address (JSON)
- subtotal
- shipping_cost
- total
- currency (default KES)
- status (enum: pending, paid, processing, shipped, delivered, cancelled, refunded)
- pesapal_order_tracking_id
- pesapal_merchant_reference
- ga4_purchase_sent (boolean — prevents duplicate Measurement Protocol events)
- created_at, updated_at

### `order_items`
- id
- order_id (FK)
- product_id (FK)
- product_name (snapshot)
- product_sku (snapshot)
- unit_price (snapshot)
- quantity
- subtotal

### `contact_submissions`
- id
- name
- email
- phone
- subject
- message
- created_at, updated_at

### `newsletter_subscribers`
- id
- email (unique)
- subscribed_at
- unsubscribed_at (nullable)

Add indexes on: `products.slug`, `products.category_id`, `products.is_active`, `orders.reference`, `orders.pesapal_order_tracking_id`, `carts.session_id`

---

## PesaPal Integration

Use PesaPal REST API v3 (OAuth 2.0).

**Environment variables:**
```env
PESAPAL_CONSUMER_KEY=USSRWqG+RegjFTKog47as4jgc7M/h04u
PESAPAL_CONSUMER_SECRET=YUdcY/bGkQfaBcY3dyLfr7gSy5g=
PESAPAL_ENVIRONMENT=live   # or live
PESAPAL_CALLBACK_URL=https://yourdomain.co.ke/api/pesapal/callback
```

**Flow:**
1. `POST /api/Auth/RequestToken` → get bearer token (cache for 5 mins)
2. `POST /api/Transactions/SubmitOrderRequest` → get redirect URL
3. Redirect customer to PesaPal hosted page
4. PesaPal POSTs to `PESAPAL_CALLBACK_URL` (IPN)
5. `GET /api/Transactions/GetTransactionStatus` → verify payment status
6. Update order, fire Measurement Protocol `purchase` event, send confirmation email

Never mark an order as paid without server-side verification from PesaPal API.

---

## SEO Requirements

- Unique `<title>` and `<meta name="description">` on every page (set in page-level Blade views)
- Open Graph tags (`og:title`, `og:description`, `og:image`, `og:url`) on all pages
- Twitter Card tags
- Canonical URL on all pages (especially important for filtered product listing URLs)
- Structured data (JSON-LD):
  - `Product` schema on all product detail pages
  - `Organization` schema on homepage
  - `BreadcrumbList` schema on product and category pages
- Semantic HTML: `<header>`, `<main>`, `<footer>`, `<nav>`, `<section>`, `<article>`
- Alt text on all product images (populated from product name + category if not set manually)
- XML sitemap at `/sitemap.xml` (generated by `spatie/laravel-sitemap`)
- `robots.txt` blocking `/cart`, `/checkout`, `/orders/*`, `/admin/*`
- Heading hierarchy: one `<h1>` per page, logical `<h2>`–`<h4>` nesting
- Clean, keyword-rich URL slugs for products and categories

**Suggested page titles:**
- `Waterlift Energy Limited | Water & Energy Solutions in Kenya`
- `Heatpumps for Sale in Kenya | Waterlift Energy`
- `Elevated Water Towers Kenya | Waterlift Energy`
- `Solar Water Heaters Kenya | Waterlift Energy Limited`

---

## Performance Requirements
- Images served from storage with responsive `srcset` (generate 400w, 800w, 1200w variants via Intervention Image)
- Lazy-load all product images below the fold
- Vite asset bundling with CSS/JS minification
- Page cache for product detail pages (invalidate on product update)
- GMC feed cached for 24 hours
- Avoid loading GTM scripts until cookie consent given (Consent Mode v2)
- Target LCP < 2.5s on mobile

---

## Accessibility Requirements
- All form inputs have associated `<label>` elements
- Keyboard-navigable product filters and cart interactions
- Sufficient colour contrast (WCAG AA — check `#262261` and `#ee7f23` against backgrounds)
- Focus-visible rings on all interactive elements (Tailwind `focus-visible:ring`)
- All product images have descriptive alt text
- Cart quantity inputs have accessible labels
- Error messages linked to form fields via `aria-describedby`

---

## Navigation

**Primary Nav:**
- Logo (home link)
- Products (dropdown with category links)
- About Us
- Contact
- Cart icon (live item count via Livewire)

Sticky nav on desktop. Hamburger menu on mobile (Alpine.js).

**Footer:**
- Brand tagline
- Quick links: Products, About, Contact, Privacy Policy, Terms
- Contact details: address, phone, email
- Social links (placeholders until accounts confirmed)
- Company registration note

---

## Homepage Layout

Recommended section order:
1. Hero (full-width, brand tagline, CTA: "Shop Products")
2. Category cards (4 categories with icons/images)
3. Elevated Towers carousel (scroll-snap, price + "Add to Cart" on each card)
4. Featured Heatpumps, Booster Pumps & Solar Water Heaters grid (Jumia-style cards with prices)
5. Why Waterlift (trust signals: 4 icons with short copy)
6. Newsletter signup
7. Footer

---

## Content Rules

### Do NOT fabricate:
- Customer testimonials or reviews
- Installation case studies or project references
- Specific technical certifications not confirmed by client
- Partner / brand logos not confirmed
- Stock levels (use "In Stock" / "Made to Order" as defaults)
- Delivery time guarantees

### Placeholders:
- Where product images are missing, use a branded placeholder SVG (`WE` initials on `#262261` background)
- Where specs are missing, include a spec row marked `[TBC]`
- Team/staff section: leave as placeholder unless bios are supplied

---

## Admin Panel

The site requires a built-in admin panel (no third-party CMS). Accessible at `/admin`, protected by Laravel's auth middleware with a separate `admin` role guard.

### Admin Sections

#### Dashboard
- Summary stats: total orders today/week/month, revenue, low stock alerts
- Recent orders table (last 10, with status)

#### Products (`/admin/products`)
- List all products with search, filter by category, filter by status
- Create / Edit / Delete products
- Fields: name, slug (auto-generated), SKU, category, brand, price, stock status, stock quantity, short description, full description, specifications (key-value pairs, sortable), images (upload multiple, drag to reorder, set primary)
- Bulk actions: activate, deactivate, delete
- Product image uploads stored in `storage/app/public/products/`

#### Categories (`/admin/categories`)
- List, create, edit, delete categories
- Sort order drag-and-drop
- Category image upload

#### Orders (`/admin/orders`)
- List all orders with filters: status, date range, search by reference/email
- Order detail view:
  - Customer info
  - Line items
  - PesaPal payment reference
  - Status update (processing → shipped → delivered)
  - Internal notes field
- Order status change triggers email notification to customer

#### Contact Submissions (`/admin/contacts`)
- List and view contact form submissions
- Mark as read/resolved

#### Newsletter Subscribers (`/admin/newsletter`)
- List all subscribers with subscription date
- Export to CSV

#### GMC Feed Management (`/admin/feed`)
- Preview feed products (which products are included)
- Manually trigger feed regeneration
- Show last generated timestamp

### Admin Auth
- Separate `is_admin` boolean on `users` table (or a `roles` table if expansion needed later)
- Login at `/admin/login` — separate from customer login
- Rate-limited admin login (5 attempts per minute)
- All admin routes behind `auth` + `admin` middleware

### Admin UI Stack
- Blade + Livewire (same stack as frontend)
- Tailwind CSS with a clean, minimal admin theme (sidebar nav, white content area)
- No third-party admin packages (no Filament, Voyager, or Nova) unless specifically requested

---

## Customer Account & Order Tracking

### Authentication
- Customer registration and login at `/login`, `/register`
- Optional guest checkout (no account required to purchase)
- Link guest order to account if customer registers post-purchase using same email
- Password reset via email

### Customer Dashboard (`/account`)

#### My Orders (`/account/orders`)
- List all past orders (reference, date, total, status)
- Order detail view (`/account/orders/{reference}`):
  - Items ordered (image, name, quantity, price)
  - Shipping address
  - Payment reference
  - Current status with visual progress indicator: `Paid → Processing → Shipped → Delivered`
  - Estimated delivery note (static copy, not a real-time tracker unless courier API added later)

#### My Profile (`/account/profile`)
- Update name, email, phone
- Change password
- Saved shipping address (pre-fill on next checkout)

### Guest Order Tracking
- `/track-order` — public page
- Customer enters order reference + email to view order status (no login required)
- Useful for PesaPal redirect flow where customer may not have an account

### User Auth Stack
- Laravel Breeze (Blade + Tailwind variant) — provides login, register, password reset, email verification out of the box
- Extend with account dashboard pages listed above

### Database Additions for Customer Auth

#### `users` table (extends Laravel default)
- Add: `phone`, `is_admin` (boolean), `shipping_address` (JSON, nullable)

---

## Google Compliance Checklist

Before going live, verify:
- [ ] GTM container tag present on all pages (head + noscript body)
- [ ] `view_item` fires on product pages with correct product data
- [ ] `add_to_cart` fires with correct item data
- [ ] `purchase` event fires server-side (Measurement Protocol) after payment verification
- [ ] GMC feed validates in Google Merchant Center (no disapproved products)
- [ ] All product pages have Product JSON-LD structured data
- [ ] Privacy Policy page published and linked in footer
- [ ] Cookie consent banner implemented with Consent Mode v2
- [ ] GAds conversion action linked to GA4 `purchase` key event
- [ ] Enhanced Conversions configured (hashed email on purchase)
- [ ] `transaction_id` is unique per order (prevents revenue duplication in GA4)
- [ ] GTM Preview Mode confirms all tags fire without errors in production

---

## Suggested Development Sequence

1. Laravel project setup — Breeze auth, config, `.env` structure, MySQL connection
2. Database migrations and seeders (categories + sample products + admin user)
3. Product model, category model, relationships
4. Product listing page (Blade + Livewire filter)
5. Product detail page (with GTM `view_item` dataLayer)
6. Homepage (hero, carousel, featured grid)
7. Cart (Livewire-powered, session-based)
8. Checkout form (Livewire multi-step)
9. PesaPal integration (sandbox → test → live)
10. Order confirmation + Measurement Protocol `purchase` event
11. Contact page + newsletter form
12. Customer account dashboard (orders list, order detail, profile)
13. Guest order tracking page (`/track-order`)
14. Admin panel — products, categories, orders, contacts
15. Admin panel — dashboard stats, newsletter export
16. GMC XML feed generation + scheduled command + admin feed preview
17. GTM container setup + dataLayer validation (all events)
18. SEO tags, JSON-LD, sitemap, robots.txt
19. Cookie consent banner (Consent Mode v2)
20. Performance optimisation (image variants, caching, Vite build)
21. Accessibility audit
22. Google compliance checklist review
23. Staging deploy → production deploy

---

## What "Done" Looks Like

The finished site should:
- Display all product categories and individual products cleanly
- Allow every product to be added to cart and purchased online via PesaPal
- Feed accurate product data to Google Merchant Center automatically (all active products)
- Track all user journeys in GA4 with correct e-commerce events
- Report purchases to Google Ads as conversions (server-side, reliable)
- Let customers create accounts, log in, and track their orders
- Allow guest order tracking without an account via `/track-order`
- Provide a fully functional admin panel for managing products, orders, and contacts
- Be fully responsive on mobile, tablet, and desktop
- Pass Google's structured data testing tool for all product pages
- Have a working cookie consent banner before any tracking fires
- Be ready for production deployment on a Kenya-based hosting environment

---

## Final Instruction to Claude

Build the Waterlift Energy Limited e-commerce website as a robust, Google-compliant, mobile-first product shop using Laravel + Blade + Livewire + Tailwind CSS. Every product is purchasable online — there is no quote-only flow. Prioritise correct Google tracking architecture from day one — the GTM dataLayer events, Measurement Protocol purchase tracking, and GMC product feed are not afterthoughts, they are core deliverables. Keep the codebase clean, modular, and easy to extend with new product categories later.
