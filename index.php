<?php
require_once 'inc/config.php';
require_once 'inc/auth.php';
requireLogin();
?>
<?php include 'header.php'; ?>

<!-- Hero Section -->
<div class="hero">
    <h1>Welcome to GlowCosmetics</h1>
    <p>Discover your natural glow with our premium skincare and cosmetics</p>
    <a href="products.php" class="btn-primary">Shop Now →</a>
</div>

<!-- Features Section -->
<div class="features" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin: 4rem 0;">
    <div style="text-align: center; padding: 2rem; background: white; border-radius: 20px;">
        <div style="font-size: 3rem;"></div>
        <h3>100% Cruelty-Free</h3>
        <p>Never tested on animals, always ethical</p>
    </div>
    <div style="text-align: center; padding: 2rem; background: white; border-radius: 20px;">
        <div style="font-size: 3rem;"></div>
        <h3>Natural Ingredients</h3>
        <p>Clean beauty with organic components</p>
    </div>
    <div style="text-align: center; padding: 2rem; background: white; border-radius: 20px;">
        <div style="font-size: 3rem;"></div>
        <h3>Dermatologist Tested</h3>
        <p>Safe for all skin types</p>
    </div>
    <div style="text-align: center; padding: 2rem; background: white; border-radius: 20px;">
        <div style="font-size: 3rem;"></div>
        <h3>Free Shipping</h3>
        <p>On orders over $50</p>
    </div>
</div>

<!-- Featured Products -->
<div class="featured-section">
    <h2>Featured Products</h2>
    <div class="product-grid">
        <?php
        $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 4");
        $featured = $stmt->fetchAll();
        foreach($featured as $product):
        ?>
        <div class="product-card">
            <?php if($product['image'] && file_exists($product['image'])): ?>
                <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
            <?php else: ?>
                <div class="no-image"></div>
            <?php endif; ?>
            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
            <p class="price">$<?php echo number_format($product['price'], 2); ?></p>
            <p class="description"><?php echo substr(htmlspecialchars($product['description']), 0, 80); ?>...</p>
            <div class="product-actions">
                <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn-secondary" style="flex: 1; text-align: center;">View Details</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Newsletter Section -->
<div style="background: linear-gradient(135deg, #0f2a2a, #0f2a2a); padding: 3rem; border-radius: 30px; text-align: center; margin: 4rem 0;">
    <h3 style="color: white; font-size: 1.8rem; margin-bottom: 1rem;">Get 10% Off Your First Order!</h3>
    <p style="color: white; margin-bottom: 1.5rem;">Subscribe to our newsletter for exclusive offers and skincare tips</p>
    <form style="max-width: 500px; margin: 0 auto; display: flex; gap: 1rem;">
        <input type="email" placeholder="Enter your email" style="flex: 1; border: none;">
        <button type="submit" class="btn-primary" style="background: #273D36; color: white;">Subscribe</button>
    </form>
</div>

<?php include 'footer.php'; ?>