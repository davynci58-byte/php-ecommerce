<?php
session_start();
require_once __DIR__ . '/config/database.php';

if (!isset($_SESSION['user_id'], $_POST['product_id'])) {
    header('Location: /login.php');
    exit;
}

$db = getDB();
$product_id = (int) $_POST['product_id'];

// Check product exists
$stmt = $db->prepare("SELECT id FROM products WHERE id = ?");
$stmt->execute([$product_id]);
if (!$stmt->fetch()) {
    header('Location: /');
    exit;
}

// Insert or increment quantity
$stmt = $db->prepare("INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, 1)
    ON CONFLICT(user_id, product_id) DO UPDATE SET quantity = quantity + 1");
$stmt->execute([$_SESSION['user_id'], $product_id]);

$ref = $_SERVER['HTTP_REFERER'] ?? '/';
header("Location: $ref");
