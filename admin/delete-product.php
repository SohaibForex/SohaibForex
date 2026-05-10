<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { header('Location: index.php'); exit; }
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['id'])) {
    $id  = intval($_POST['id']);
    $ret = $_POST['return'] ?? 'products';
    $db  = db();

    // Get image to delete file
    $row = $db->query("SELECT image FROM products WHERE id=$id LIMIT 1")->fetch_assoc();
    if ($row) {
        $img = $row['image'];
        if ($img && strpos($img, 'http') !== 0) {
            $file = '../uploads/products/' . $img;
            if (file_exists($file)) @unlink($file);
        }
        $db->query("DELETE FROM products WHERE id=$id");
    }

    $target = $ret === 'dashboard' ? 'dashboard.php' : 'products.php';
    header('Location: ' . $target . '?msg=deleted');
    exit;
}

header('Location: products.php');
exit;
?>
