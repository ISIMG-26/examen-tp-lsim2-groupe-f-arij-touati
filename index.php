<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

$featured = dbAll(
    'SELECT p.*, c.name AS cat_name
     FROM products p
     JOIN categories c ON p.category_id = c.id
     WHERE p.is_featured = 1
     ORDER BY p.id DESC
     LIMIT 6'
);

include 'includes/header.php';
?>

<main>

<!-- HERO -->
<section class="hero">
    <div class="container hero-inner">

        <div class="hero-text">
            <h1>
                Enjoy the food you <span>love</span>,
                <br>delivered fast to your door
            </h1>

            <p>
                Fresh ingredients, authentic flavors,
                and quick delivery anytime you are hungry.
            </p>

            <div class="hero-actions">
                <a href="<?= BASE_URL ?>/products.php" class="btn btn-white">
                    View Menu
                </a>

                <?php if (!isLogged()): ?>
                <a href="<?= BASE_URL ?>/register.php" class="btn btn-ghost">
                    Create Account
                </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="hero-image">
            <img src="<?= BASE_URL ?>/assets/images/logo.png" alt="TastyGo Logo">
        </div>

    </div>
</section>

<!-- PRODUCTS -->
<section class="section">
<div class="container">

    <div class="section-header">
        <h2>Popular Dishes</h2>
    </div>

    <div class="products-grid">

        <?php foreach ($featured as $p): ?>
        <div class="product-card">

            <div class="product-img">
                <img src="<?= BASE_URL ?>/assets/images/products/<?= e($p['image']) ?>" class="food-img">

                <?php if ($p['is_offer']): ?>
                    <span class="badge-offer">Offer</span>
                <?php endif; ?>

                <span class="badge-featured">Popular</span>
            </div>

            <div class="product-body">

                <div class="product-cat"><?= e($p['cat_name']) ?></div>

                <div class="product-name"><?= e($p['name']) ?></div>

                <div class="product-desc"><?= e($p['description']) ?></div>

                <div class="product-footer">

                    <div>
                        <div class="product-price">
                            <?= money($p['price']) ?>
                        </div>

                        <?php if ($p['old_price'] > 0): ?>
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

    </div>

</div>
</section>

</main>

<?php include 'includes/footer.php'; ?>