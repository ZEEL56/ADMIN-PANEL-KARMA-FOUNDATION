# NGO Admin Panel — Setup & Deployment

A lightweight PHP + MySQL admin panel: Dashboard, Initiatives, Gallery, Team
Members, Events, News/Blog, Partners, and Contact Info — every change is
live on your site instantly (no rebuild step).

## 1. Upload the files

Upload the entire `ngo-admin` folder to your Hostinger account as `/admin`
(so it's reachable at `yoursite.com/admin`). Easiest way: **hPanel → File
Manager**, or FTP with FileZilla.

## 2. Create the database

1. Hostinger hPanel → **Databases → MySQL Databases** → create a new database and user.
2. Note the **database name**, **username**, and **password**.
3. Open **phpMyAdmin** for that database → **Import** → upload `schema.sql`.
   This creates all the tables.

## 3. Configure the connection

Open `config.php` and fill in your real values:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'u123456789_ngo');
define('DB_USER', 'u123456789_admin');
define('DB_PASS', 'your-real-password');
```

## 4. Create your admin login (one-time)

Visit `yoursite.com/admin/setup_admin.php` in your browser, enter the
email and password you want to log in with, and submit.

**Then delete `setup_admin.php` from the server immediately** — leaving it
online lets anyone create an admin account.

## 5. Log in

Go to `yoursite.com/admin/login.php` and sign in with the email/password
you just created.

## 6. Make sure `/uploads` is writable

The `uploads` folder needs write permission (usually `755` or `775` on
Hostinger — check via File Manager → right-click → Permissions if uploads
fail).

## Wiring it to your public site

Your public-facing pages (the ones visitors see) should read from the same
database instead of static HTML, e.g.:

```php
<?php
require_once __DIR__ . '/admin/includes/db.php';
$pdo = get_db();
$initiatives = $pdo->query("SELECT * FROM initiatives WHERE status='active'")->fetchAll();
foreach ($initiatives as $i) {
    echo '<h3>' . htmlspecialchars($i['name']) . '</h3>';
    echo '<img src="/uploads/' . htmlspecialchars($i['photo']) . '">';
}
```

Do this for each section (gallery, team, events, news, partners) on the
corresponding public page — that's what makes "upload a photo → it shows
up on the live site" actually happen.

## Security notes already built in
- Passwords hashed with `password_hash()` / verified with `password_verify()`
- All SQL uses prepared statements (no injection risk)
- CSRF token on every form
- Uploaded files validated by real MIME type, not just extension
- `.htaccess` in `/uploads` blocks any script from executing there
- Session ID regenerated on login (prevents session fixation)

## File structure
```
ngo-admin/
├── config.php              ← your DB credentials
├── schema.sql               ← import this into MySQL
├── setup_admin.php          ← run once, then delete
├── login.php / logout.php
├── index.php                ← dashboard
├── initiatives.php
├── gallery.php
├── team.php
├── events.php
├── news.php
├── partners.php
├── contact.php
├── includes/
│   ├── db.php
│   ├── auth.php
│   ├── helpers.php
│   ├── layout_top.php
│   └── layout_bottom.php
└── uploads/
    └── .htaccess
```
