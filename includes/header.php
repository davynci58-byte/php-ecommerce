<?php
session_start();
require_once __DIR__ . '/../config/database.php';

$db = getDB();

// Get cart count for logged-in users
$cartCount = 0;
if (isset($_SESSION['user_id'])) {
    $stmt = $db->prepare("SELECT SUM(quantity) FROM cart_items WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $cartCount = (int) $stmt->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'ShopBase' ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header>
        <div class="container header-inner">
            <a href="/" class="logo">⚡ ShopBase</a>
            <form action="/search.php" method="GET" class="search-bar">
                <input type="text" name="q" placeholder="Search products..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                <button type="submit">🔍</button>
            </form>
            <nav>
                <a href="/">Home</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="/cart.php">Cart (<?= $cartCount ?>)</a>
                    <a href="/logout.php">Logout</a>
                    <span class="user-greeting">👋 <?= htmlspecialchars($_SESSION['username']) ?></span>
                <?php else: ?>
                    <a href="/login.php">Login</a>
                    <a href="/register.php">Register</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="container">
