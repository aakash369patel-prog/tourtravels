# Himalayan Journeys — Laravel Tours & Travels Website

Dynamic tours and travel website built with **Laravel** and **MySQL** (MySQL only — no SQLite in `.env`).

Inspired by package layouts similar to [Glacial Adventures](https://www.glacialadventures.in/).

## Requirements

- PHP 8.2+
- Composer
- MySQL (XAMPP)
- Apache (XAMPP) or `php artisan serve`

## Setup

1. Copy environment file (already created on install):

   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

2. Ensure `.env` uses **MySQL**:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=tour_and_travels
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. Create database in phpMyAdmin or MySQL:

   ```sql
   CREATE DATABASE tour_and_travels CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

4. Install dependencies & migrate:

   ```bash
   composer install
   php artisan migrate --seed
   php artisan storage:link
   ```

## Run (virtual host — recommended)

1. **Hosts file** (once, as Administrator): double-click `scripts\setup-vhost-hosts.cmd`  
   Or run `scripts\setup-vhost-hosts.ps1` in an elevated PowerShell.

2. **Apache vhost** is defined in `D:\xampp\apache\conf\extra\httpd-vhosts.conf`  
   (snippet backup: `scripts\httpd-tour-travels-vhost.conf`).

3. Restart **Apache** in the XAMPP Control Panel.

4. Open **`http://tour-travels.test`** (`.env` `APP_URL` must match).

Verify PHP under Apache: `.\scripts\check-apache-php.ps1`

**Option B — Artisan server** (dev only)

```bash
php artisan serve
```

## Admin panel

- URL: `/admin/login`
- Email: `admin@tours.local`
- Password: `password`

Manage categories, tour packages, booking inquiries, and site settings (phone, addresses, banners).

## Public features

- Homepage with destinations, featured deals, honeymoon & family sections
- Package listing with advanced filters (budget, nights, departure, discount, customizable, active offers) and sort options
- Package detail page with gallery, day-wise itinerary, map, exclusions, live price estimate, and tour+train combo links
- Train search deep-links from packages with stations pre-filled (`config/tour_train_hubs.php`)
- All package content loaded dynamically from MySQL

## Default admin credentials

Change the admin password after first login in production.

## Booking enquiry notifications (email & WhatsApp)

When a visitor submits a **tour** or **train** enquiry, the app sends:

- **Admin email** — new lead details + link to `/admin/inquiries`
- **Customer email** — thank-you message with reference number and office phone

### Configure email

1. In `.env`, set your mail driver (Gmail SMTP example):

   ```env
   MAIL_MAILER=smtp
   MAIL_HOST=smtp.gmail.com
   MAIL_PORT=587
   MAIL_SCHEME=tls
   MAIL_USERNAME=your@gmail.com
   MAIL_PASSWORD=your-google-app-password
   MAIL_FROM_ADDRESS=noreply@yourdomain.com
   MAIL_FROM_NAME="${APP_NAME}"
   ```

2. Set who receives admin alerts:

   ```env
   BOOKING_NOTIFY_ADMIN_EMAILS=sales@yourcompany.com,manager@yourcompany.com
   ```

   Or use **Admin → Site Settings → Booking notify email** (comma-separated).

3. For local testing without SMTP, keep `MAIL_MAILER=log` and read `storage/logs/laravel.log`.

4. Send a test:

   ```bash
   php artisan bookings:test-notifications --email=you@example.com
   php artisan bookings:test-notifications --type=train --email=you@example.com
   ```

### Optional WhatsApp (Twilio or Meta)

```env
WHATSAPP_NOTIFY_ENABLED=true
WHATSAPP_DRIVER=twilio
WHATSAPP_ADMIN_PHONE=+917876468424
TWILIO_ACCOUNT_SID=...
TWILIO_AUTH_TOKEN=...
TWILIO_WHATSAPP_FROM=whatsapp:+14155238886
```

Set `WHATSAPP_NOTIFY_CUSTOMER=true` to also send a short confirmation to the guest’s phone (requires an approved WhatsApp business sender).

## Richer package pages (admin)

After migrating, seed sample gallery/itinerary/add-on content:

```bash
php artisan migrate
php artisan db:seed --class=RichPackageContentSeeder
```

In **Admin → Packages**, you can edit day-wise itinerary (`Day 1|Title|Details`), exclusions, hotel category, best season, map query, gallery uploads, and optional price add-ons for the calculator on the public package page.

## SEO & marketing

- Per-page meta title/description (packages & destination categories in admin)
- Open Graph + Twitter cards and JSON-LD (`TravelAgency`, `TouristTrip`, `Offer`, destination `Article`)
- XML sitemap: `/sitemap.xml` · robots: `/robots.txt` (blocks `/admin`)
- Destination guides: `/destinations` and `/destinations/{category-slug}`

Seed guide copy:

```bash
php artisan db:seed --class=DestinationGuideSeeder
```

Set `APP_URL` in `.env` to your live domain so canonical URLs and `robots.txt` Sitemap line are correct (update `public/robots.txt` Sitemap URL for production).

## Reviews & testimonials

- Guests submit reviews on **package** and **destination** pages (moderated before publish)
- **Admin → Reviews** — approve, reject, feature on homepage
- Star averages on package cards; `AggregateRating` JSON-LD when reviews exist

Sample reviews:

```bash
php artisan db:seed --class=ReviewSeeder
```

## Build your trip (hotel wizard)

- **`/build-your-trip`** — 3-step wizard: destinations + nights → hotel star (3★/4★/5★) + travelers → instant estimate → enquiry to admin
- Pricing: per **room per night** (double occupancy) + configurable **extras %** for cabs/meals estimate
- Enquiries: `inquiry_type=trip_wizard` with `wizard_itinerary` JSON and `quoted_fare`
- **Admin → Trip wizard** — destination rates

```env
TRIP_WIZARD_ENABLED=true
TRIP_WIZARD_EXTRAS_PERCENT=15
```

```bash
php artisan db:seed --class=TripWizardDestinationSeeder
```

## Cab / tempo / airport transfers

- Public page **`/transfers`** — pick route, Sedan / Innova / Tempo, one-way or round-trip **instant quote**, then enquiry form
- Enquiries use `inquiry_type=transfer` with vehicle, trip type, and quoted fare (re-validated server-side)
- **Admin → Transfers** — manage routes and per-vehicle fares
- Ideal for hill-station legs (Chandigarh/Delhi/Pathankot ↔ Manali, Dharamshala, Shimla)

```env
TRANSFERS_ENABLED=true
```

Sample routes:

```bash
php artisan db:seed --class=TransferRouteSeeder
```

## B2B agent portal

Separate login for **local travel agents** at `/agent/login` (not customer or admin).

- **Net rates** — extra B2B % off public price per package (`b2b_extra_discount_percent` on packages) or per-agent **net unit overrides** in Admin → B2B Agents
- **Commission** — estimated as % of net booking value (per-agent or site default)
- **Bulk enquiry** — one client, multiple package lines; each line notifies admin and appears on the agent dashboard with batch ref

Admin: **B2B Agents** to create accounts (agency, code, commission, optional net overrides).

```env
AGENT_PORTAL_ENABLED=true
AGENT_DEFAULT_NET_DISCOUNT_PERCENT=8
AGENT_DEFAULT_COMMISSION_PERCENT=10
```

Demo agent (after seed):

```bash
php artisan db:seed --class=AgentSeeder
```

Email: `agent@tours.local` · Password: `password`

## Coupons & seasonal offers

- **Admin → Coupons** — percent or fixed discounts, min order, usage limits, date range, flash-sale flag
- Package pages: **Promo code** field on the price estimate; applies to enquiries and Razorpay advance (re-validated server-side)
- Homepage **flash offers** section and hero countdown when a banner is linked to a coupon (**Admin → Site Settings → banner → Linked promo**)
- Package cards show **Limited time** when `valid_till` is within 30 days; package detail shows a countdown
- Deep link: `/packages/{slug}?coupon=JPTRIP10`

```env
COUPONS_ENABLED=true
```

Or **Admin → Site Settings → Coupons enabled**.

Sample promos:

```bash
php artisan db:seed --class=CouponSeeder
```

## Customer accounts (optional login)

Booking and train enquiry forms work **without** login. When enabled, customers can register at `/register` or sign in at `/login` to:

- See **enquiry history** and status (`new` → `contacted` → `quoted` → `booked` → `closed`)
- **Wishlist** packages (Save on package pages)
- Update **profile** (name, phone, password)
- View **advance payment** receipts (when Razorpay is enabled)

Past enquiries are linked automatically when the customer registers or logs in with the **same email** used on the form.

```env
CUSTOMER_ACCOUNTS_ENABLED=true
```

Or **Admin → Site Settings → Customer accounts enabled**. Set to disabled to turn off wishlist and enquiry tracking only; `/login` remains available if online payments are enabled.

Staff use `/admin/login` — separate from customer accounts.

## Online advance payment (optional, Razorpay)

**Customer login required** (`/register`, `/login`). Staff use `/admin/login` separately.

1. Enable in `.env`:

   ```env
   PAYMENTS_ENABLED=true
   RAZORPAY_KEY_ID=rzp_test_...
   RAZORPAY_KEY_SECRET=...
   ```

   Or **Admin → Site Settings → Payments enabled**.

2. On package pages, logged-in customers see **Pay advance with Razorpay** (uses the price calculator: adults, children, add-ons).

3. After payment:
   - Auto **receipt** (package line items, advance, balance) emailed to customer
   - **Admin email** notification (same inboxes as booking enquiries)
   - Receipt view: `/account/receipts/{receiptNumber}`

4. **Admin → Payments** lists all transactions.

PayU is configured in `config/payments.php` for future use; only Razorpay is implemented today.