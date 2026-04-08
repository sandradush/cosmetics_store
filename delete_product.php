<?php
require_once 'inc/config.php';
require_once 'inc/auth.php';
requireLogin();

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if ($product) {
    // Check permission
    if ($_SESSION['role'] === 'admin' || $product['created_by'] == $_SESSION['user_id']) {
        // Delete image file if exists
        if ($product['image'] && file_exists($product['image'])) {
            unlink($product['image']);
        }
        
        $delete = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $delete->execute([$id]);
        $_SESSION['success'] = "Product deleted successfully!";
    } else {
        $_SESSION['error'] = "You don't have permission to delete this product";
    }
}

header("Location: products.php");
exit();
?>