<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

if (isLogged()) redirect(BASE_URL . '/index.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $pass  = trim($_POST['password'] ?? '');

    if (!$email || !$pass) {

        $error = 'Please fill all fields.';

    } else {

        $user = dbOne(
            'SELECT * FROM users WHERE email=?',
            [$email]
        );

        if ($user && password_verify($pass, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['email']   = $user['email'];
            $_SESSION['role']    = $user['role'];
            $_SESSION['address'] = $user['address'];

            redirect(BASE_URL . '/index.php');

        } else {

            $error = 'Invalid email or password.';
        }
    }
}

include 'includes/header.php';
?>

<main class="auth-page">
<div class="auth-card">

<div class="auth-header">
<h2>Welcome Back</h2>
<p>Login to TastyGo</p>
</div>

<?php if ($error): ?>
<div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<form method="POST">

<div class="form-group">
<label>Email</label>
<input type="email" name="email"
value="<?= e($_POST['email'] ?? '') ?>" required>
</div>

<div class="form-group">
<label>Password</label>
<input type="password" name="password" required>
</div>

<button type="submit" class="btn btn-orange btn-full">
Login
</button>

</form>

<div class="auth-switch">
No account?
<a href="<?= BASE_URL ?>/register.php">Register</a>
</div>

</div>
</main>

<?php include 'includes/footer.php'; ?>