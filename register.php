<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

if (isLogged()) redirect(BASE_URL . '/index.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $pass    = trim($_POST['password'] ?? '');
    $pass2   = trim($_POST['password2'] ?? '');

    if (!$name || !$email || !$pass) {

        $error = 'Please fill required fields.';

    } elseif ($pass !== $pass2) {

        $error = 'Passwords do not match.';

    } else {

        $user = dbOne(
            'SELECT id FROM users WHERE email=?',
            [$email]
        );

        if ($user) {

            $error = 'Email already exists.';

        } else {

            $hash = password_hash($pass, PASSWORD_DEFAULT);

            $id = dbInsert(
                'INSERT INTO users(name,email,phone,address,password,role)
                 VALUES(?,?,?,?,?,?)',
                [$name,$email,$phone,$address,$hash,'customer']
            );

            $_SESSION['user_id'] = $id;
            $_SESSION['name']    = $name;
            $_SESSION['email']   = $email;
            $_SESSION['role']    = 'customer';
            $_SESSION['address'] = $address;

            redirect(BASE_URL . '/index.php');
        }
    }
}

include 'includes/header.php';
?>

<main class="auth-page">
<div class="auth-card">

<div class="auth-header">
<h2>Create Account</h2>
<p>Join TastyGo</p>
</div>

<?php if ($error): ?>
<div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<form method="POST">

<div class="form-group">
<label>Name *</label>
<input type="text" name="name"
value="<?= e($_POST['name'] ?? '') ?>" required>
</div>

<div class="form-group">
<label>Email *</label>
<input type="email" name="email"
value="<?= e($_POST['email'] ?? '') ?>" required>
</div>

<div class="form-group">
<label>Phone</label>
<input type="text" name="phone"
value="<?= e($_POST['phone'] ?? '') ?>">
</div>

<div class="form-group">
<label>Address</label>
<input type="text" name="address"
value="<?= e($_POST['address'] ?? '') ?>">
</div>

<div class="form-group">
<label>Password *</label>
<input type="password" name="password" required>
</div>

<div class="form-group">
<label>Confirm Password *</label>
<input type="password" name="password2" required>
</div>

<button type="submit" class="btn btn-orange btn-full">
Create Account
</button>

</form>

<div class="auth-switch">
Already have account?
<a href="<?= BASE_URL ?>/login.php">Login</a>
</div>

</div>
</main>

<?php include 'includes/footer.php'; ?>