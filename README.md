# TastyGo – Food Ordering Website
## Team Member
- Arij Touati

## Section
LSIM 2 - Groupe F

## Work Distribution
This project was completed individually.

---

## Quick Start (XAMPP / WAMP)

### 1. Copy the project
```
C:\xampp\htdocs\TastyGo\
```

### 2. Import the database
- Open **phpMyAdmin** → `http://localhost/phpmyadmin`
- Create a database named **`tastygo`**
- Click **Import** → select `database/tastygo.sql` → click **Go**

### 3. Configure the app
Edit `includes/config.php` if needed:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'tastygo');
define('DB_USER', 'root');
define('DB_PASS', '');           
define('BASE_URL', '/TastyGo');
```

### 4. Open the site
```
http://localhost/TastyGo/
```

---

## Project Structure

```
TastyGo/
├── index.php           ← Home page (hero + featured products)
├── products.php        ← Menu / shop with category filters
├── cart.php            ← Shopping cart + place order
├── login.php           ← Login
├── register.php        ← Registration
├── profile.php         ← User profile + order history
├── logout.php          ← Session destroy & redirect
│
├── includes/
│   ├── config.php      ← App settings, constants & helpers
│   ├── db.php          ← PDO singleton + query helpers
│   ├── header.php      ← Sticky navbar with cart badge
│   └── footer.php      ← Footer + toast container + JS link
│
├── ajax/
│   └── main.php        ← AJAX: add / update / delete cart items
│
├── assets/
│   ├── css/style.css   ← All styles, structured by page
│   ├── js/main.js      ← All JavaScript (AJAX, toast, cart)
│   └── images/
│       ├── logo.png
│       └── products/   ← Product images (jpg)
│
└── database/
    └── tastygo.sql     ← Full MySQL schema + seed data
```

---

## Features

### Pages
- **Home** – hero banner, featured / popular dishes grid
- **Menu** – full product grid, sidebar filter by category & offers
- **Cart** – quantity controls, remove items, order summary, place order
- **Login** – session-based authentication
- **Register** – validation, auto-login on success
- **Profile** – view & edit personal info, full order history with status badges

### JavaScript / AJAX
- Add to cart without page reload
- Live cart badge update in navbar
- Update item quantity (− / +) via AJAX
- Remove cart item via AJAX with row animation
- Toast notifications (success / error)

### Database
- `users` – registration, authentication, role management
- `categories` – product categories (burgers, pizza, desserts, juice)
- `products` – name, description, price, old price, image, featured/offer flags
- `cart` – per-user cart with quantity
- `orders` – order total, status, delivery address, note
- `order_items` – snapshot of each ordered product (name, price, qty)

### Design
- Orange `#FF6B35` brand theme
- Fully responsive (mobile · tablet · desktop)
- CSS Grid & Flexbox layout
- Smooth hover effects & transitions
- Sticky navbar with active link highlight
- Status badges (pending / preparing / on the way / delivered / cancelled)

---

## Database Schema

```sql
categories  (id, name, slug, created_at)

products    (id, category_id, name, description, price, old_price,
             image, is_featured, is_offer, created_at)

users       (id, name, email, phone, address, password, role, created_at)

cart        (id, user_id, product_id, qty, added_at)

orders      (id, user_id, total, status, address, note, created_at)

order_items (id, order_id, product_id, product_name, price, qty)
```

---

## Security

- Passwords hashed with `password_hash()` / verified with `password_verify()`
- All database queries use **PDO prepared statements** — no SQL injection
- All output escaped with `htmlspecialchars()` — no XSS
- Cart and order routes protected by session login check

---

## Configuration Reference (`includes/config.php`)

| Constant       | Default       | Description                        |
|----------------|---------------|------------------------------------|
| `SITE_NAME`    | `TastyGo`     | Site name shown in `<title>`       |
| `CURRENCY`     | `DT`          | Currency suffix for prices         |
| `DELIVERY_FEE` | `5.99`        | Fixed delivery fee added to orders |
| `DB_HOST`      | `localhost`   | MySQL host                         |
| `DB_NAME`      | `tastygo`     | Database name                      |
| `DB_USER`      | `root`        | Database user                      |
| `DB_PASS`      | *(empty)*     | Database password                  |
| `BASE_URL`     | `/TastyGo`    | Root URL path of the project       |

---
