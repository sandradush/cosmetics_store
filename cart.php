<?php
require_once 'inc/config.php';
require_once 'inc/auth.php';
requireLogin();

// Remove from cart
if (isset($_GET['remove'])) {
    $delete = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $delete->execute([$_GET['remove'], $_SESSION['user_id']]);
    $_SESSION['success'] = "Item removed from cart";
    header("Location: cart.php");
    exit();
}

$stmt = $pdo->prepare("SELECT c.id as cart_id, p.*, c.quantity 
                       FROM cart c 
                       JOIN products p ON c.product_id = p.id 
                       WHERE c.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$cart_items = $stmt->fetchAll();

$total = 0;
foreach($cart_items as $item) {
    $total += $item['price'] * $item['quantity'];
}

include 'header.php';
?>

<div class="cart-page">
    <div class="cart-header">
        <h1>Shopping Cart</h1>
        <p>Review your items before proceeding to checkout</p>
    </div>
    
    <?php if(count($cart_items) > 0): ?>
        <div class="cart-content">
            <div class="cart-items">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($cart_items as $item): ?>
                        <tr>
                            <td class="product-name">
                                <?php echo htmlspecialchars($item['name']); ?>
                            </td>
                            <td class="product-price">
                                $<?php echo number_format($item['price'], 2); ?>
                            </td>
                            <td class="product-quantity">
                                <?php echo $item['quantity']; ?>
                            </td>
                            <td class="product-subtotal">
                                $<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                            </td>
                            <td class="product-action">
                                <a href="?remove=<?php echo $item['cart_id']; ?>" class="remove-btn" onclick="return confirm('Remove this item?')">Remove</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="cart-summary">
                <h3>Order Summary</h3>
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span>$<?php echo number_format($total, 2); ?></span>
                </div>
                <div class="summary-row">
                    <span>Shipping:</span>
                    <span>Free</span>
                </div>
                <div class="summary-row total">
                    <span>Total:</span>
                    <span>$<?php echo number_format($total, 2); ?></span>
                </div>
                <div class="cart-actions">
                    <a href="products.php" class="btn-secondary">Continue Shopping</a>
                    <button class="btn-primary checkout-btn" onclick="alert('This is a demo - no payment required!')">Proceed to Checkout</button>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="empty-cart">
            <div class="empty-cart-icon">🛒</div>
            <h3>Your cart is empty</h3>
            <p>Looks like you haven't added any products to your cart yet.</p>
            <a href="products.php" class="btn-primary">Start Shopping</a>
        </div>
    <?php endif; ?>
</div>

<style>
.cart-page {
    padding: 2rem 0;
}

.cart-header {
    text-align: center;
    margin-bottom: 2rem;
}

.cart-header h1 {
    font-size: 2.5rem;
    color: #2c3e50;
    margin-bottom: 0.5rem;
}

.cart-header p {
    color: #7f8c8d;
}

.cart-content {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 2rem;
}

.cart-items {
    background: white;
    border-radius: 12px;
    border: 1px solid #ecf0f1;
    overflow-x: auto;
}

.cart-table {
    width: 100%;
    border-collapse: collapse;
}

.cart-table th {
    background: #f8f9fa;
    padding: 1rem;
    text-align: left;
    color: #2c3e50;
    font-weight: 600;
    border-bottom: 1px solid #ecf0f1;
}

.cart-table td {
    padding: 1rem;
    border-bottom: 1px solid #ecf0f1;
    color: #34495e;
}

.product-name {
    font-weight: 500;
}

.product-price,
.product-subtotal {
    color: #e74c3c;
    font-weight: 500;
}

.remove-btn {
    color: #e74c3c;
    text-decoration: none;
    font-size: 0.9rem;
}

.remove-btn:hover {
    text-decoration: underline;
}

.cart-summary {
    background: white;
    padding: 1.5rem;
    border-radius: 12px;
    border: 1px solid #ecf0f1;
    height: fit-content;
}

.cart-summary h3 {
    color: #2c3e50;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid #ecf0f1;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    padding: 0.8rem 0;
    color: #34495e;
}

.summary-row.total {
    border-top: 1px solid #ecf0f1;
    margin-top: 0.5rem;
    padding-top: 1rem;
    font-weight: 700;
    font-size: 1.1rem;
    color: #2c3e50;
}

.cart-actions {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
}

.cart-actions .btn-secondary,
.cart-actions .btn-primary {
    flex: 1;
    text-align: center;
}

.empty-cart {
    text-align: center;
    padding: 4rem;
    background: white;
    border-radius: 12px;
    border: 1px solid #ecf0f1;
}

.empty-cart-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
}

.empty-cart h3 {
    color: #2c3e50;
    margin-bottom: 0.5rem;
}

.empty-cart p {
    color: #7f8c8d;
    margin-bottom: 1.5rem;
}

@media (max-width: 768px) {
    .cart-content {
        grid-template-columns: 1fr;
    }
    
    .cart-header h1 {
        font-size: 2rem;
    }
    
    .cart-table th,
    .cart-table td {
        padding: 0.8rem;
        font-size: 0.9rem;
    }
}
</style>

<?php include 'footer.php'; ?>