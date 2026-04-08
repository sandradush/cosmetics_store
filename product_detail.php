<?php
require_once 'inc/config.php';
require_once 'inc/auth.php';
requireLogin();

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT p.*, u.name as owner FROM products p LEFT JOIN users u ON p.created_by = u.id WHERE p.id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    $_SESSION['error'] = "Product not found";
    header("Location: products.php");
    exit();
}

include 'header.php';
?>

<div class="product-detail-page">
    <div class="product-detail-container">
        <div class="product-detail-image">
            <?php if($product['image'] && file_exists($product['image'])): ?>
                <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
            <?php else: ?>
                <div class="no-image-placeholder">
                    <span>No Image Available</span>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="product-detail-info">
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>
            
            <div class="product-meta">
                <span class="product-price">$<?php echo number_format($product['price'], 2); ?></span>
                <span class="product-owner">Added by: <?php echo htmlspecialchars($product['owner'] ?? 'Administrator'); ?></span>
            </div>
            
            <div class="product-description">
                <h3>Description</h3>
                <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            </div>
            
            <div class="product-actions-detail">
                <form method="POST" action="add_to_cart.php">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <button type="submit" class="btn-primary">Add to Cart</button>
                </form>
                <a href="products.php" class="btn-secondary">Back to Products</a>
            </div>
        </div>
    </div>
</div>

<style>
.product-detail-page {
    padding: 2rem 0;
}

.product-detail-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
    background: white;
    border-radius: 12px;
    border: 1px solid #ecf0f1;
    overflow: hidden;
}

.product-detail-image {
    background: #f8f9fa;
    min-height: 400px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.product-detail-image img {
    width: 100%;
    height: auto;
    object-fit: cover;
}

.no-image-placeholder {
    text-align: center;
    color: #bdc3c7;
    font-size: 1rem;
}

.product-detail-info {
    padding: 2rem;
}

.product-detail-info h1 {
    font-size: 2rem;
    color: #2c3e50;
    margin-bottom: 1rem;
    font-weight: 700;
}

.product-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #ecf0f1;
}

.product-price {
    font-size: 1.8rem;
    font-weight: 700;
    color: #e74c3c;
}

.product-owner {
    color: #7f8c8d;
    font-size: 0.9rem;
}

.product-description h3 {
    font-size: 1.2rem;
    color: #2c3e50;
    margin-bottom: 0.8rem;
    font-weight: 600;
}

.product-description p {
    color: #34495e;
    line-height: 1.7;
    margin-bottom: 2rem;
}

.product-actions-detail {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
}

@media (max-width: 768px) {
    .product-detail-container {
        grid-template-columns: 1fr;
    }
    
    .product-detail-info h1 {
        font-size: 1.5rem;
    }
    
    .product-price {
        font-size: 1.5rem;
    }
}
</style>

<?php include 'footer.php'; ?>