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
- Package listing with search/filter (category, section)
- Package detail page with enquiry form
- All package content loaded dynamically from MySQL

## Default admin credentials

Change the admin password after first login in production.