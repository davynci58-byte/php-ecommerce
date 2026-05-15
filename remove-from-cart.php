<?php
session_start();
require_once __DIR__ . '/config/database.php';

if (!isset($_SESSION['user_id'], $_POST['product_id'])) {
    header('Location: /login.php');
    exit;
}

$db = getDB();
$product_id = (int) $_POST['product_id'];

$action = $_POST['action'] ?? 'remove';

if ($action === 'decrement') {
    $stmt = $db->prepare("UPDATE cart_items SET quantity = quantity - 1 WHERE user_id = ? AND product_id = ? AND quantity > 1");
    $stmt->execute([$_SESSION['user_id'], $product_id]);
} else {
    $stmt = $db->prepare("DELETE FROM cart_items WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$_SESSION['user_id'], $product_id]);
}

header('Location: /cart.php');
