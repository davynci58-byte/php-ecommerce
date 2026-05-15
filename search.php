<?php
$q = trim($_GET['q'] ?? '');
$title = $q ? "Search: $q" : 'Search';
require __DIR__ . '/includes/header.php';

$db = getDB();
$products = [];

if ($q) {
    $stmt = $db->prepare("SELECT * FROM products WHERE name LIKE ? OR description LIKE ? OR category LIKE ? ORDER BY created_at DESC");
    $like = "%$q%";
    $stmt->execute([$like, $like, $like]);
    $products = $stmt->fetchAll();
}
?>

<h1 class="page-title">Search</h1>
<p class="page-subtitle"><?= $q ? "Results for \"$q\"" : 'Type something to search' ?></p>

<?php if ($q && empty($products)): ?>
    <div class="cart-empty">
        <div class="big-icon">🔍</div>
        <h2>No results found</h2>
        <p>Try different keywords or <a href="/">browse all products</a>.</p>
    </div>
<?php elseif (!empty($products)): ?>
    <p style="margin-bottom:15px;color:var(--muted);"><?= count($products) ?> product(s) found</p>
    <div class="products">
        <?php foreach ($products as $p): ?>
            <div class="product-card">
                <div class="product-icon"><?= svgIcon($p['image']) ?></div>
                <span class="category"><?= htmlspecialchars($p['category']) ?></span>
                <h3><?= htmlspecialchars($p['name']) ?></h3>
                <p class="desc"><?= htmlspecialchars($p['description']) ?></p>
                <div class="price">$<?= number_format($p['price'], 2) ?></div>
                <div class="actions">
                    <a href="/product.php?id=<?= $p['id'] ?>" class="btn btn-outline btn-sm">View</a>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <form action="/add-to-cart.php" method="POST" style="flex:1;">
                            <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                            <button type="submit" class="btn btn-primary btn-sm" style="width:100%;">Add to Cart</button>
                        </form>
                    <?php else: ?>
                        <a href="/login.php" class="btn btn-primary btn-sm">Login to Buy</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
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
