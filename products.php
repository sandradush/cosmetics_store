<?php
require_once 'inc/config.php';
require_once 'inc/auth.php';
requireLogin();

// Handle search
$search = $_GET['search'] ?? '';

if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? OR description LIKE ? ORDER BY id DESC");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
}
$products = $stmt->fetchAll();

include 'header.php';
?>

<div class="products-page">
    <div class="products-header">
        <h1>Our Products</h1>
        <p>Discover our curated collection of premium skincare and cosmetics</p>
        
        <!-- Search Bar -->
        <form method="GET" class="search-form">
            <input type="text" name="search" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Search</button>
        </form>
        
        <!-- Category Filters -->
        <div class="category-filters">
            <a href="products.php" class="filter-btn <?php echo !$search ? 'active' : ''; ?>">All</a>
            <a href="products.php?search=serum" class="filter-btn">Serums</a>
            <a href="products.php?search=moisturizer" class="filter-btn">Moisturizers</a>
            <a href="products.php?search=cleanser" class="filter-btn">Cleansers</a>
            <a href="products.php?search=cream" class="filter-btn">Creams</a>
        </div>
    </div>

    <?php if (count($products) > 0): ?>
        <div class="product-grid">
            <?php foreach($products as $product): ?>
            <div class="product-card">
                <?php if($product['image'] && file_exists($product['image'])): ?>
                    <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                <?php else: ?>
                    <div class="no-image">
                        <span>No Image</span>
                    </div>
                <?php endif; ?>
                
                <div class="product-info">
                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p class="price">$<?php echo number_format($product['price'], 2); ?></p>
                    <p class="description"><?php echo substr(htmlspecialchars($product['description']), 0, 80); ?>...</p>
                    
                    <div class="product-buttons">
                        <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn-view">View Details</a>
                        <?php if ($_SESSION['role'] === 'admin' || $product['created_by'] == $_SESSION['user_id']): ?>
                            <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn-edit">Edit</a>
                            <a href="delete_product.php?id=<?php echo $product['id']; ?>" class="btn-delete" onclick="return confirm('Delete this product?')">Delete</a>
                        <?php endif; ?>
                    </div>
                    
                    <form method="POST" action="add_to_cart.php" class="add-to-cart-form">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <button type="submit" class="btn-cart">Add to Cart</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="no-results">
            <h3>No products found</h3>
            <p>Try a different search term or <a href="add_product.php">add your first product</a></p>
        </div>
    <?php endif; ?>

    <!-- Add Product Button -->
    <div class="add-product-container">
        <a href="add_product.php" class="btn-primary">Add New Product</a>
    </div>
</div>

<style>
.products-page {
    padding: 2rem 0;
}

.products-header {
    text-align: center;
    margin-bottom: 3rem;
}

.products-header h1 {
    font-size: 2.5rem;
    color: #2c3e50;
    margin-bottom: 0.5rem;
}

.products-header p {
    color: #7f8c8d;
    margin-bottom: 2rem;
}

.search-form {
    max-width: 500px;
    margin: 0 auto 2rem;
    display: flex;
    gap: 0.5rem;
}

.search-form input {
    flex: 1;
    padding: 0.8rem 1rem;
    border: 1px solid #ecf0f1;
    border-radius: 8px;
    font-size: 0.95rem;
}

.search-form input:focus {
    outline: none;
    border-color: #3498db;
}

.search-form button {
    padding: 0.8rem 1.5rem;
    background: #3498db;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 500;
}

.search-form button:hover {
    background: #2980b9;
}

.category-filters {
    display: flex;
    justify-content: center;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.filter-btn {
    padding: 0.5rem 1.2rem;
    background: #ecf0f1;
    color: #34495e;
    text-decoration: none;
    border-radius: 20px;
    font-size: 0.9rem;
    transition: all 0.2s;
}

.filter-btn:hover,
.filter-btn.active {
    background: #3498db;
    color: white;
}

.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 2rem;
    margin-bottom: 3rem;
}

.product-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid #ecf0f1;
    transition: transform 0.2s;
}

.product-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.product-card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
}

.no-image {
    width: 100%;
    height: 220px;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #bdc3c7;
}

.product-info {
    padding: 1.2rem;
}

.product-info h3 {
    font-size: 1.1rem;
    color: #2c3e50;
    margin-bottom: 0.5rem;
}

.price {
    font-size: 1.3rem;
    font-weight: 700;
    color: #e74c3c;
    margin-bottom: 0.5rem;
}

.description {
    color: #7f8c8d;
    font-size: 0.85rem;
    line-height: 1.4;
    margin-bottom: 1rem;
}

.product-buttons {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 0.8rem;
}

.btn-view, .btn-edit, .btn-delete {
    flex: 1;
    padding: 0.5rem;
    text-align: center;
    text-decoration: none;
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight: 500;
}

.btn-view {
    background: #ecf0f1;
    color: #34495e;
}

.btn-view:hover {
    background: #3498db;
    color: white;
}

.btn-edit {
    background: #f39c12;
    color: white;
}

.btn-edit:hover {
    background: #e67e22;
}

.btn-delete {
    background: #e74c3c;
    color: white;
}

.btn-delete:hover {
    background: #c0392b;
}

.btn-cart {
    width: 100%;
    padding: 0.7rem;
    background: #2c3e50;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 500;
    transition: background 0.2s;
}

.btn-cart:hover {
    background: #3498db;
}

.no-results {
    text-align: center;
    padding: 4rem;
    background: white;
    border-radius: 12px;
    border: 1px solid #ecf0f1;
}

.no-results h3 {
    color: #2c3e50;
    margin-bottom: 0.5rem;
}

.add-product-container {
    text-align: center;
    margin-top: 2rem;
}

@media (max-width: 768px) {
    .products-header h1 {
        font-size: 2rem;
    }
    
    .product-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include 'footer.php'; ?>