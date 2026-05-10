<?php
require_once 'config.php';

$db = db();
$errors = [];
$success = [];

// Products table
$db->query("CREATE TABLE IF NOT EXISTS products (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(255) NOT NULL,
    short_desc    VARCHAR(500) DEFAULT '',
    description   TEXT,
    price         DECIMAL(10,2) DEFAULT 0.00,
    price_label   VARCHAR(100) DEFAULT 'Contact for Price',
    image         VARCHAR(500) DEFAULT '',
    category      VARCHAR(100) DEFAULT 'EA Robot',
    features      TEXT DEFAULT '',
    is_featured   TINYINT(1) DEFAULT 0,
    is_active     TINYINT(1) DEFAULT 1,
    sort_order    INT DEFAULT 0,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)");
$success[] = "Products table ready.";

// Admins table
$db->query("CREATE TABLE IF NOT EXISTS admins (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(100) UNIQUE NOT NULL,
    password   VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
$success[] = "Admins table ready.";

// Insert default admin if not exists
$res = $db->query("SELECT id FROM admins WHERE username='sohaibforec' LIMIT 1");
if ($res->num_rows === 0) {
    $hash = password_hash('sohaib123', PASSWORD_DEFAULT);
    $db->query("INSERT INTO admins (username, password) VALUES ('sohaibforec', '$hash')");
    $success[] = "Admin account created. Username: sohaibforec / Password: sohaib123";
} else {
    $success[] = "Admin account already exists.";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Setup - Sohaib Forex</title>
<style>
body{background:#0d0d0d;color:#fff;font-family:sans-serif;display:flex;justify-content:center;align-items:center;min-height:100vh;margin:0}
.box{background:#111;border:1px solid #D4AF37;border-radius:12px;padding:40px;max-width:500px;width:90%}
h1{color:#D4AF37;margin-bottom:20px;font-size:1.5rem}
.ok{color:#4caf50;padding:8px 0;border-bottom:1px solid #1a1a1a}
.err{color:#f44336;padding:8px 0}
.btn{display:inline-block;margin-top:20px;padding:12px 28px;background:#D4AF37;color:#000;font-weight:700;border-radius:6px;text-decoration:none}
.warn{color:#D4AF37;margin-top:20px;font-size:.85rem}
</style>
</head>
<body>
<div class="box">
    <h1>⚙ Sohaib Forex — Setup</h1>
    <?php foreach($success as $m): ?><div class="ok">✓ <?= e($m) ?></div><?php endforeach; ?>
    <?php foreach($errors  as $m): ?><div class="err">✗ <?= e($m) ?></div><?php endforeach; ?>
    <a class="btn" href="index.php">Go to Website</a>
    <p class="warn">⚠ Delete or rename this file after setup for security.</p>
</div>
</body>
</html>
