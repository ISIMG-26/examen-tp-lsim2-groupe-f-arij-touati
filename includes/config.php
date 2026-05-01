<?php
// ── Application configuration ──────────────────────────────
define('SITE_NAME',    'TastyGo');
define('CURRENCY',     'DT');
define('DELIVERY_FEE', 5.99);
define('DB_HOST',      'localhost');
define('DB_NAME',      'tastygo');
define('DB_USER',      'root');
define('DB_PASS',      '');       

// Start session once
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper: is user logged in?
function isLogged(): bool {
    return isset($_SESSION['user_id']);
}

// Helper: redirect
function redirect(string $url): void {
    header("Location: $url");
    exit;
}

// Helper: sanitize output
function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// Helper: format price
function money(float $amount): string {
    return number_format($amount, 2) . ' DT';
}

define('BASE_URL', '/TastyGo');
