<?php
// ─── Database Configuration ───────────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_USER', 'usma_usman_2');
define('DB_PASS', '123456');
define('DB_NAME', 'usma_usman_2');

// ─── Site Configuration ───────────────────────────────────────────────────
define('SITE_NAME', 'Sohaib Forex');
define('WA_NUM',    '923024685228');
define('WA_URL',    'https://wa.me/923024685228');
define('PHONE',     '+92 302 4685228');

// ─── Database Connection ──────────────────────────────────────────────────
function db() {
    static $c = null;
    static $failed = false;
    if ($failed) return null;
    if (!$c) {
        $c = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($c->connect_error) {
            $c = null;
            $failed = true;
            return null;
        }
        $c->set_charset('utf8mb4');
    }
    return $c;
}

// ─── Helpers ──────────────────────────────────────────────────────────────
function e($s)  { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function sq($s) { return db()->real_escape_string((string)$s); }

function imgSrc($img, $fromAdmin = false) {
    if (empty($img)) return '';
    if (strpos($img, 'http') === 0) return $img;
    $base = $fromAdmin ? '../uploads/products/' : 'uploads/products/';
    return $base . $img;
}

function waLink($productName = '') {
    $msg = $productName ? "Hi, I'm interested in your EA product: $productName" : "Hi, I'm interested in your forex services.";
    return WA_URL . '?text=' . rawurlencode($msg);
}
?>
