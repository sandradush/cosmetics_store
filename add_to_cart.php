<?php
require_once 'inc/config.php';
require_once 'inc/auth.php';
requireLogin();

$product_id = $_POST['product_id'];
$user_id = $_SESSION['user_id'];

// Check if already in cart
$check = $pdo->prepare("SELECT id FROM cart WHERE user_id = ? AND product_id = ?");
$check->execute([$user_id, $product_id]);

if ($check->fetch()) {
    $update = $pdo->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND product_id = ?");
    $update->execute([$user_id, $product_id]);
} else {
    $insert = $pdo->prepare("INSERT INTO cart (user_id, product_id) VALUES (?, ?)");
    $insert->execute([$user_id, $product_id]);
}

$_SESSION['success'] = "Product added to cart!";
header("Location: cart.php");
exit();
?>