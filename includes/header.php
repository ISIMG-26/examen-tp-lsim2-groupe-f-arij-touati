<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

/* Cart count */
$cartCount = 0;

if (isLogged()) {
    $cartRow = dbOne(
        'SELECT SUM(qty) AS total FROM cart WHERE user_id = ?',
        [$_SESSION['user_id']]
    );

    $cartCount = (int)($cartRow['total'] ?? 0);
}

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title><?= e(SITE_NAME) ?></title>

        <meta name="base" content="<?= BASE_URL ?>">

        <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">

        <link rel="icon" type="image/png" href="<?= BASE_URL ?>/assets/images/logo.png">    
    </head>

<body>

<!--HEADER-->
<nav class="navbar">
    <div class="container nav-inner">

        <a href="<?= BASE_URL ?>/index.php" class="nav-logo">
            <img src="<?= BASE_URL ?>/assets/images/logo.png" alt="TastyGo" class="logo-img">
            <span class="logo-text">TastyGo</span>
        </a>

        <ul class="nav-links">

            <li>
                <a href="<?= BASE_URL ?>/index.php"
                   class="<?= $currentPage=='index.php' ? 'active' : '' ?>">
                   Home
                </a>
            </li>

            <li>
                <a href="<?= BASE_URL ?>/products.php"
                   class="<?= $currentPage=='products.php' ? 'active' : '' ?>">
                   Menu
                </a>
            </li>

            <?php if (isLogged()): ?>

                <li>
                    <a href="<?= BASE_URL ?>/cart.php"
                       class="<?= $currentPage=='cart.php' ? 'active' : '' ?>">
                       Cart

                       <?php if ($cartCount > 0): ?>
                           <span class="cart-badge"><?= $cartCount ?></span>
                       <?php endif; ?>
                    </a>
                </li>

                <li>
                    <a href="<?= BASE_URL ?>/profile.php"
                       class="<?= $currentPage=='profile.php' ? 'active' : '' ?>">
                       Profile
                    </a>
                </li>

                <li>
                    <a href="<?= BASE_URL ?>/logout.php" class="btn-register">
                        Logout
                    </a>
                </li>

            <?php else: ?>

                <li>
                    <a href="<?= BASE_URL ?>/login.php" class="btn-login">
                        Login
                    </a>
                </li>

                <li>
                    <a href="<?= BASE_URL ?>/register.php" class="btn-register">
                        Sign Up
                    </a>
                </li>

            <?php endif; ?>

        </ul>

    </div>
</nav>