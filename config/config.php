<?php
date_default_timezone_set('Asia/Dhaka');
define('BASE_URL', '/web-tech-final/delivery/');
define('DATA_DIR', __DIR__ . '/../data/');
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('REMEMBER_COOKIE', 'ds_remember');
define('FILTER_COOKIE', 'ds_filter');

// MySQL database settings (XAMPP defaults)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'electric_shop');

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function url(string $route = ''): string { return BASE_URL . 'index.php' . ($route ? "?$route" : ''); }
function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function err(array $errors, string $f): string { return isset($errors[$f]) ? '<small class="error">' . e($errors[$f]) . '</small>' : '<small class="error"></small>'; }
function badge(string $s): string { return '<span class="badge ' . strtolower(str_replace(' ', '-', $s)) . '">' . e($s) . '</span>'; }
function tk($n): string { return '৳' . number_format($n); }
// Ismita12345