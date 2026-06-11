# AquaPure — Water Ordering Website (PHP + MySQL for Laragon)

A clean, animated water-ordering website built with PHP and MySQL, ready to run locally with **Laragon** (or XAMPP).

## Features
- Beautiful animated landing page with full-screen background pictures (slideshow)
- Services section: 24-hour FREE delivery, 100% clean water, affordable pricing, 24/7 support
- Persuasive call-to-action sections
- Separate sign-up / login pages (different look from the dashboard)
- Ordering section — **1 litre = KSh 10**
- User enters: contact, delivery address, payment method
- Order history page
- Secure password hashing, prepared statements (PDO), session auth
- Fully responsive, smooth CSS animations

## Setup with Laragon (recommended)

1. **Install Laragon Full** from https://laragon.org/download
2. Copy the `aquapure` folder into:
   ```
   C:\laragon\www\
   ```
3. Start Laragon → click **Start All** (Apache + MySQL).
4. Open the database tool:
   - Click **Database** in Laragon, OR open http://localhost/phpmyadmin
5. Create the database & tables:
   - Run the SQL file `sql/aquapure.sql` (Import in phpMyAdmin, or paste in HeidiSQL).
6. Open your site:
   ```
   http://aquapure.test       (Laragon auto-virtual-host)
   http://localhost/aquapure  (works too)
   ```

### Default Laragon DB credentials
- Host: `localhost`
- User: `root`
- Password: *(empty)*
- DB name: `aquapure`

If yours differ, edit `config/db.php`.

## Folder Structure
```
aquapure/
├── index.php              ← Landing / dashboard
├── config/
│   └── db.php             ← Database connection (PDO)
├── includes/
│   ├── header.php
│   ├── footer.php
│   └── auth.php
├── pages/
│   ├── login.php
│   ├── signup.php
│   ├── logout.php
│   ├── order.php          ← Place an order (1 L = KSh 10)
│   └── my-orders.php      ← Order history
├── assets/
│   ├── css/style.css
│   ├── js/main.js
│   └── images/            ← Hero & background pictures
└── sql/
    └── aquapure.sql       ← Database schema
```

## Notes
- Built with **PHP 8+** and **MySQL/MariaDB**.
- The "Java" mention in your brief isn't a fit for shared-hosting water-ordering — PHP handles it end-to-end. If you specifically need Java (Spring Boot), tell me and I'll port it.
- Test login: register a new account via **Sign Up**.

Enjoy! 💧
