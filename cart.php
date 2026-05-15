<?php
$title = 'ShopBase — Cart';
require __DIR__ . '/includes/header.php';

if (!isset($_SESSION['user_id'])):
?>
    <div class="form-card">
        <h2>Login Required</h2>
        <p style="text-align:center">You need to <a href="/login.php">login</a> to view your cart.</p>
    </div>
<?php else:
    $db = getDB();
    $stmt = $db->prepare("
        SELECT c.quantity, c.product_id, p.name, p.price, p.image
        FROM cart_items c
        JOIN products p ON p.id = c.product_id
        WHERE c.user_id = ?
        ORDER BY c.created_at DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $items = $stmt->fetchAll();

    if (empty($items)):
?>
    <div class="cart-empty">
        <div class="big-icon">🛒</div>
        <h2>Your cart is empty</h2>
        <p>Add some products from the <a href="/">home page</a>!</p>
    </div>
<?php else:
        $total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));
?>
    <h1 class="page-title">Your Cart</h1>
    <p class="page-subtitle"><?= count($items) ?> item(s) in your cart</p>

    <ul class="cart-items">
        <?php foreach ($items as $item): ?>
            <li class="cart-item">
                <div class="item-info">
                    <span class="item-icon"><?= svgIcon($item['image']) ?></span>
                    <div>
                        <div class="item-name"><?= htmlspecialchars($item['name']) ?></div>
                        <div class="item-price">$<?= number_format($item['price'], 2) ?> each</div>
                    </div>
                </div>
                <div class="item-qty">
                    <form action="/remove-from-cart.php" method="POST" style="display:inline;">
                        <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                        <input type="hidden" name="action" value="decrement">
                        <button type="submit" class="btn btn-outline btn-sm">−</button>
                    </form>
                    <span><strong><?= $item['quantity'] ?></strong></span>
                    <form action="/add-to-cart.php" method="POST" style="display:inline;">
                        <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                        <button type="submit" class="btn btn-outline btn-sm">+</button>
                    </form>
                    <span style="min-width:70px;text-align:right;font-weight:600;">
                        $<?= number_format($item['price'] * $item['quantity'], 2) ?>
                    </span>
                    <form action="/remove-from-cart.php" method="POST" style="display:inline;">
                        <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm">✕</button>
                    </form>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>

    <div class="cart-total">
        Total: $<?= number_format($total, 2) ?>
    </div>
<?php endif; endif;

function svgIcon($name) {
    $icons = [
        'headphones.svg' => '🎧', 'notebook.svg' => '📓', 'bottle.svg' => '💧',
        'keyboard.svg' => '⌨️', 'backpack.svg' => '🎒', 'lamp.svg' => '💡',
        'mug.svg' => '☕', 'shoes.svg' => '👟', 'speaker.svg' => '🔊',
        'plant.svg' => '🪴', 'mouse.svg' => '🖱️', 'yoga.svg' => '🧘',
        'placeholder.svg' => '📦',
    ];
    return $icons[$name] ?? '📦';
}

require __DIR__ . '/includes/footer.php';
