<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

$categories = dbAll('SELECT * FROM categories ORDER BY id');

$catSlug = trim($_GET['cat'] ?? '');
$search  = trim($_GET['q'] ?? '');
$offer   = isset($_GET['offer']) ? 1 : 0;

/* FILTER */
$where  = [];
$params = [];

if ($catSlug) {
    $where[] = 'c.slug = ?';
    $params[] = $catSlug;
}

if ($search) {
    $where[] = '(p.name LIKE ? OR p.description LIKE ?)';
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($offer) {
    $where[] = 'p.is_offer = 1';
}

$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$products = dbAll(
    "SELECT p.*, c.name AS cat_name
     FROM products p
     JOIN categories c ON p.category_id = c.id
     $whereSQL
     ORDER BY p.is_featured DESC, p.id DESC",
    $params
);

include 'includes/header.php';
?>

<main class="section">
<div class="container">

<div class="shop-layout">

<!-- SIDEBAR -->
<aside class="shop-sidebar">

<h3>Filter</h3>

<div class="filter-group">
<label>Category</label>

<a href="products.php" class="filter-chip <?= !$catSlug && !$offer ? 'active' : '' ?>">
All
</a>

<?php foreach($categories as $cat): ?>
<a href="products.php?cat=<?= $cat['slug'] ?>"
class="filter-chip <?= $catSlug === $cat['slug'] ? 'active' : '' ?>">
<?= e($cat['name']) ?>
</a>
<?php endforeach; ?>

</div>

<div class="filter-group">
<label>Offers</label>

<a href="products.php" class="filter-chip <?= !$offer ? 'active' : '' ?>">
All Products
</a>

<a href="products.php?offer=1" class="filter-chip <?= $offer ? 'active' : '' ?>">
Special Offers
</a>

</div>

</aside>

<!-- PRODUCTS -->
<div class="shop-main">

<div class="products-grid">

<?php if(!$products): ?>

<div class="no-results">
<p>No products found.</p>
</div>

<?php else: ?>

<?php foreach($products as $p): ?>

<div class="product-card">

<div class="product-img">

<img
src="assets/images/products/<?= e($p['image']) ?>"
class="food-img"
alt="<?= e($p['name']) ?>"
>

<?php if($p['is_offer']): ?>
<span class="badge-offer">Offer</span>
<?php endif; ?>

<?php if($p['is_featured']): ?>
<span class="badge-featured">Popular</span>
<?php endif; ?>

</div>

<div class="product-body">

<div class="product-cat"><?= e($p['cat_name']) ?></div>

<div class="product-name"><?= e($p['name']) ?></div>

<div class="product-desc"><?= e($p['description']) ?></div>

<div class="product-footer">

<div>
<div class="product-price"><?= money($p['price']) ?></div>

<?php if($p['old_price'] > 0): ?>
<div class="product-old-price">
<?= money($p['old_price']) ?>
</div>
<?php endif; ?>

</div>

<button class="btn btn-orange btn-sm" data-add="<?= $p['id'] ?>">
Add
</button>

</div>

</div>

</div>

<?php endforeach; ?>
<?php endif; ?>

</div>

</div>

</div>
</div>
</main>

<?php include 'includes/footer.php'; ?>