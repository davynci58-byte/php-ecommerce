# ShopBase ⚡

PHP e-commerce site with cart, login, and search — no checkout.

## Features

- Product listing with category filters
- Full-text search (name, description, category)
- User registration & login (session-based, passwords hashed)
- Cart with add/remove/increment/decrement
- Clean responsive UI
- SQLite — zero database setup
- Auto-seeded with 12 products

## Quick Start

```bash
php -S localhost:8080 -t .
```

Open `http://localhost:8080` in your browser. First run auto-creates the database and seed data.

## Stack

- PHP 8.3 (no framework)
- SQLite via PDO
- CSS (no framework)
- Sessions for auth

## Structure

```
├── index.php              # Home + product grid
├── product.php            # Single product view
├── login.php / register.php / logout.php
├── cart.php               # Full cart with +/- controls
├── add-to-cart.php        # POST handler
├── remove-from-cart.php   # DELETE / decrement
├── search.php             # Search across products
├── config/database.php    # SQLite schema + seed
├── css/style.css          # Styling
├── includes/              # Header + footer
└── data/                  # SQLite DB (gitignored)
```

## License

MIT
