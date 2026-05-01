<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

if (!isLogged()) redirect(BASE_URL . '/login.php');

$userId = $_SESSION['user_id'];
$user = dbOne('SELECT * FROM users WHERE id = ?', [$userId]);

$orders = dbAll(
    'SELECT o.*, GROUP_CONCAT(oi.product_name, " x", oi.qty SEPARATOR ", ") AS items_text
     FROM orders o
     LEFT JOIN order_items oi ON o.id = oi.order_id
     WHERE o.user_id = ?
     GROUP BY o.id
     ORDER BY o.id DESC',
    [$userId]
);

$orderCount = count($orders);

// Handle profile update
$updateMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name    = trim($_POST['name']    ?? '');
    $phone   = trim($_POST['phone']   ?? '');
    $address = trim($_POST['address'] ?? '');
    if ($name) {
        dbRun('UPDATE users SET name=?, phone=?, address=? WHERE id=?',
              [$name, $phone, $address, $userId]);
        $_SESSION['name']    = $name;
        $_SESSION['address'] = $address;
        $user['name']    = $name;
        $user['phone']   = $phone;
        $user['address'] = $address;
        $updateMsg = 'success';
    }
}

$statusLabels = [
    'pending'    => ' Pending',
    'preparing'  => ' Preparing',
    'on_the_way' => ' On the way',
    'delivered'  => ' Delivered',
    'cancelled'  => ' Cancelled',
];

include 'includes/header.php';
?>
<main class="profile-page">
<div class="container">

    <!-- Profile header card -->
    <div class="profile-header">
        <div class="profile-avatar">👤</div>
        <div class="profile-info">
            <h2><?= e($user['name']) ?></h2>
            <p><?= e($user['email']) ?></p>
            <p>Member since <?= date('F Y', strtotime($user['created_at'])) ?></p>
        </div>
    </div>

    <div class="profile-grid">
        <!-- Left: info + edit form -->
        <div>
            <div class="info-card">
                <h3>Personal Info</h3>
                <?php if ($updateMsg === 'success'): ?>
                <div class="alert alert-success">Profile updated</div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" value="<?= e($user['name']) ?>" required/>
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="tel" name="phone" value="<?= e($user['phone'] ?? '') ?>" placeholder="+1 ..."/>
                    </div>
                    <div class="form-group">
                        <label>Delivery Address</label>
                        <input type="text" name="address" value="<?= e($user['address'] ?? '') ?>" placeholder="Your address"/>
                    </div>
                    <div class="form-group">
                        <label>Email (cannot change)</label>
                        <input type="email" value="<?= e($user['email']) ?>" disabled />
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-orange btn-full">
                         Save Changes
                    </button>
                </form>
            </div>
        </div>

        <!-- Right: orders -->
        <div>
            <h3>My Orders (<?= $orderCount ?>)</h3>

            <?php if (!$orders): ?>
            <div class="info-card">
                <p>No orders yet. <a href="<?= BASE_URL ?>/products.php">Start ordering!</a></p>
            </div>
            <?php else: ?>
            <?php foreach ($orders as $order): ?>
            <div class="order-card">
                <div class="order-head">
                    <span class="order-id">Order #<?= str_pad($order['id'], 3, '0', STR_PAD_LEFT) ?></span>
                    <span class="status-badge status-<?= e($order['status']) ?>">
                        <?= e($statusLabels[$order['status']] ?? $order['status']) ?>
                    </span>
                </div>
                <div class="order-items-text"><?= e($order['items_text'] ?? '—') ?></div>
                <div class="order-foot">
                    <span class="order-total"><?= money($order['total']) ?></span>
                    <span class="order-date"> <?= date('d M Y H:i', strtotime($order['created_at'])) ?></span>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

</div>
</main>
<?php include 'includes/footer.php'; ?>