<?php
$DB_PATH = __DIR__ . '/../data/ecommerce.db';

function getDB(): PDO {
    global $DB_PATH;
    $dir = dirname($DB_PATH);
    if (!is_dir($dir)) mkdir($dir, 0755, true);

    $db = new PDO("sqlite:$DB_PATH");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec("PRAGMA journal_mode=WAL");
    $db->exec("PRAGMA foreign_keys=ON");
    return $db;
}

function initDB(): void {
    $db = getDB();

    $db->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE NOT NULL,
        email TEXT UNIQUE NOT NULL,
        password_hash TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS products (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        description TEXT,
        price REAL NOT NULL,
        image TEXT DEFAULT 'placeholder.svg',
        category TEXT DEFAULT 'General',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS cart_items (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        product_id INTEGER NOT NULL,
        quantity INTEGER DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
        UNIQUE(user_id, product_id)
    )");

    // Seed products if empty
    $count = $db->query("SELECT COUNT(*) FROM products")->fetchColumn();
    if ($count == 0) {
        $products = [
            ['Wireless Headphones', 'Premium noise-cancelling wireless headphones with 30h battery.', 79.99, 'headphones.svg', 'Electronics'],
            ['Leather Notebook', 'Handcrafted A5 leather notebook, 200 pages of premium paper.', 24.99, 'notebook.svg', 'Stationery'],
            ['Smart Water Bottle', 'Temperature-displaying bottle with hydration reminder.', 34.99, 'bottle.svg', 'Lifestyle'],
            ['Mechanical Keyboard', 'RGB mechanical keyboard with Cherry MX switches.', 119.99, 'keyboard.svg', 'Electronics'],
            ['Canvas Backpack', 'Minimalist canvas backpack, fits 15" laptop.', 49.99, 'backpack.svg', 'Fashion'],
            ['Desk Lamp', 'LED desk lamp with wireless charging base.', 44.99, 'lamp.svg', 'Home'],
            ['Ceramic Mug Set', 'Set of 4 handcrafted ceramic mugs.', 29.99, 'mug.svg', 'Home'],
            ['Running Shoes', 'Lightweight mesh running shoes with cloud sole.', 89.99, 'shoes.svg', 'Sport'],
            ['Bluetooth Speaker', 'Portable waterproof speaker with deep bass.', 59.99, 'speaker.svg', 'Electronics'],
            ['Plant Pot Set', 'Set of 3 minimalist ceramic plant pots.', 39.99, 'plant.svg', 'Home'],
            ['Wireless Mouse', 'Ergonomic wireless mouse with silent clicks.', 39.99, 'mouse.svg', 'Electronics'],
            ['Yoga Mat', 'Extra thick eco-friendly yoga mat with carrying strap.', 44.99, 'yoga.svg', 'Sport'],
        ];
        $stmt = $db->prepare("INSERT INTO products (name, description, price, image, category) VALUES (?, ?, ?, ?, ?)");
        foreach ($products as $p) {
            $stmt->execute($p);
        }
    }
}
