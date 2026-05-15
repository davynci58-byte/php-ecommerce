<?php
$title = 'ShopBase — Product';
require __DIR__ . '/includes/header.php';

$id = $_GET['id'] ?? 0;
$db = getDB();
$stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p):
?>
    <div class="form-card">
        <h2>Product not found</h2>
        <p style="text-align:center"><a href="/">← Back to products</a></p>
    </div>
<?php else: ?>
    <div class="form-card" style="max-width:600px;">
        <div style="font-size:5rem;text-align:center;margin-bottom:15px;"><?= svgIcon($p['image']) ?></div>
        <span class="category" style="display:block;text-align:center;"><?= htmlspecialchars($p['category']) ?></span>
        <h2 style="text-align:center;"><?= htmlspecialchars($p['name']) ?></h2>
        <p style="text-align:center;color:var(--muted);margin:15px 0;line-height:1.6;"><?= htmlspecialchars($p['description']) ?></p>
        <div style="font-size:2rem;font-weight:700;text-align:center;margin:15px 0;">$<?= number_format($p['price'], 2) ?></div>
        <?php if (isset($_SESSION['user_id'])): ?>
            <form action="/add-to-cart.php" method="POST">
                <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                <button type="submit" class="btn btn-primary" style="width:100%;">Add to Cart</button>
            </form>
        <?php else: ?>
            <a href="/login.php" class="btn btn-primary" style="display:block;text-align:center;">Login to Add to Cart</a>
        <?php endif; ?>
        <p style="text-align:center;margin-top:15px;"><a href="/">← Back to products</a></p>
    </div>
<?php endif;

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
