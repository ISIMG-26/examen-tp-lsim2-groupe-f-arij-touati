<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

if (!isLogged()) redirect(BASE_URL . '/login.php');

$userId = $_SESSION['user_id'];

/* Load cart */
$items = dbAll(
    'SELECT c.id AS cart_id, c.qty, 
            p.id AS product_id, 
            p.name, 
            p.image,
            p.price,
            p.old_price
     FROM cart c
     JOIN products p ON c.product_id = p.id
     WHERE c.user_id = ?
     ORDER BY c.added_at',
    [$userId]
);

$subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $items));
$total    = $subtotal + DELIVERY_FEE;

/* Place Order */
$orderMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {

    /* Reload latest cart from DB before saving order */
    $items = dbAll(
        'SELECT c.id AS cart_id, c.qty, 
                p.id AS product_id, 
                p.name, 
                p.image,
                p.price,
                p.old_price
         FROM cart c
         JOIN products p ON c.product_id = p.id
         WHERE c.user_id = ?
         ORDER BY c.added_at',
        [$userId]
    );

    $subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $items));
    $total    = $subtotal + DELIVERY_FEE;

    if (!$items) {
        $orderMsg = 'error:Your cart is empty.';
    } else {

        db()->beginTransaction();

        try {
            $addr = trim($_POST['address'] ?? ($_SESSION['address'] ?? ''));
            $note = trim($_POST['note'] ?? '');

            $orderId = dbInsert(
                'INSERT INTO orders (user_id,total,status,address,note)
                 VALUES (?,?,?,?,?)',
                [$userId, $total, 'pending', $addr, $note]
            );

            foreach ($items as $item) {
                dbRun(
                    'INSERT INTO order_items
                    (order_id,product_id,product_name,price,qty)
                    VALUES (?,?,?,?,?)',
                    [
                        $orderId,
                        $item['product_id'],
                        $item['name'],
                        $item['price'],
                        $item['qty']
                    ]
                );
            }

            dbRun('DELETE FROM cart WHERE user_id=?', [$userId]);

            db()->commit();

            $orderMsg = 'success:Order #' . $orderId . ' placed successfully!';
            $items = [];
            $subtotal = 0;
            $total = DELIVERY_FEE;

        } catch (Exception $e) {
            db()->rollBack();
            $orderMsg = 'error:Something went wrong. Please try again.';
        }
    }
}

include 'includes/header.php';

[$msgType, $msgText] = $orderMsg
    ? explode(':', $orderMsg, 2)
    : ['', ''];
?>

<main class="section">
<div class="container">

<h1 class="page-title">
 Shopping Cart
</h1>

<?php if ($msgText): ?>
<div class="alert alert-<?= $msgType === 'success' ? 'success' : 'error' ?>">
    <?= e($msgText) ?>
</div>
<?php endif; ?>

<?php if (!$items): ?>

<div class="empty-cart">
    <div class="empty-icon">🛒</div>
    <h3>Your cart is empty</h3>
    <p>Looks like you haven't added anything yet.</p>

    <a href="<?= BASE_URL ?>/products.php" class="btn btn-orange">
        Browse Menu
    </a>
</div>

<?php else: ?>

<div class="cart-layout">

    <!-- LEFT -->
    <div class="cart-items">

        <?php foreach ($items as $item): ?>

        <div class="cart-item" id="cart-row-<?= $item['cart_id'] ?>">

            <div class="cart-item-img">
                <img
                    src="<?= BASE_URL ?>/assets/images/products/<?= e($item['image']) ?>"
                    class="cart-product-img"
                >
            </div>

            <div class="cart-item-info">

                <div class="cart-item-name">
                    <?= e($item['name']) ?>
                </div>

                <div class="cart-item-unit">
                    <?= money($item['price']) ?>
                    <?php if ($item['old_price'] > 0): ?>
                        <span class="old-price">
                            <?= money($item['old_price']) ?>
                        </span>
                    <?php endif; ?>
                </div>

                <div class="cart-item-total item-total">
                    <?= money($item['price'] * $item['qty']) ?>
                </div>

            </div>

            <div class="cart-item-actions">

                <div class="qty-ctrl">
                    <button type="button" onclick="updateCartQty(<?= $item['cart_id'] ?>,-1)">−</button>
                    <span class="qty-display"><?= $item['qty'] ?></span>
                    <button type="button" onclick="updateCartQty(<?= $item['cart_id'] ?>,1)">+</button>
                </div>

                <button
                    type="button"
                    class="btn-delete"
                    onclick="removeCartItem(<?= $item['cart_id'] ?>)"
                >
                    🗑️
                </button>

            </div>

        </div>

        <?php endforeach; ?>

    </div>

    <!-- RIGHT -->
    <div class="cart-sidebar">

        <div class="order-summary">

            <h3>Order Summary</h3>

            <div class="summary-row">
                <span>Subtotal</span>
                <span id="summarySubtotal"><?= money($subtotal) ?></span>
            </div>

            <div class="summary-row">
                <span>Delivery Fee</span>
                <span id="deliveryFee"><?= money(DELIVERY_FEE) ?></span>
            </div>

            <div class="summary-row total">
                <span>Total</span>
                <span id="summaryTotal"><?= money($total) ?></span>
            </div>

            <form method="POST" class="order-form">

                <div class="form-group">
                    <label>Delivery Address</label>

                    <input
                        type="text"
                        name="address"
                        placeholder="Street name, city, ZIP code"
                        value="<?= e($_SESSION['address'] ?? '') ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Order Notes</label>

                    <input
                        type="text"
                        name="note"
                        placeholder="Example: call me on arrival"
                    >
                </div>

                <button
                    type="submit"
                    name="place_order"
                    class="btn btn-orange btn-full btn-confirm"
                >
                    Confirm Order – <?= money($total) ?>
                </button>

            </form>

            <a
                href="<?= BASE_URL ?>/products.php"
                class="btn btn-outline btn-full btn-continue"
            >
                ← Continue Shopping
            </a>

        </div>

    </div>

</div>

<?php endif; ?>

</div>
</main>

<?php include 'includes/footer.php'; ?>