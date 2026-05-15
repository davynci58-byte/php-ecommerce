<?php
$title = 'ShopBase — Browse';
require __DIR__ . '/includes/header.php';

$category = $_GET['category'] ?? '';
$db = getDB();

$query = "SELECT * FROM products";
$params = [];

if ($category) {
    $query .= " WHERE category = ?";
    $params[] = $category;
}

$query .= " ORDER BY created_at DESC";
$products = $db->prepare($query);
$products->execute($params);
$products = $products->fetchAll();

// Get all categories for filter
$categories = $db->query("SELECT DISTINCT category FROM products ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);
?>

<h1 class="page-title">Products</h1>
<p class="page-subtitle">Browse what catches your eye</p>

<div class="cat-filters">
    <a href="/" class="<?= !$category ? 'active' : '' ?>">All</a>
    <?php foreach ($categories as $cat): ?>
        <a href="/?category=<?= urlencode($cat) ?>" class="<?= $category === $cat ? 'active' : '' ?>"><?= htmlspecialchars($cat) ?></a>
    <?php endforeach; ?>
</div>

<?php if (empty($products)): ?>
    <p style="text-align:center;color:var(--muted);padding:40px;">No products found.</p>
<?php else: ?>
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
<?php endif; ?>

<?php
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
