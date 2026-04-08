<?php
require_once 'inc/config.php';
require_once 'inc/auth.php';
requireLogin();

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    $_SESSION['error'] = "Product not found";
    header("Location: products.php");
    exit();
}

// Check permission
if ($_SESSION['role'] !== 'admin' && $product['created_by'] != $_SESSION['user_id']) {
    $_SESSION['error'] = "You don't have permission to edit this product";
    header("Location: products.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $image = $product['image'];
    
    // Handle new image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $file_size = $_FILES['image']['size'];
        
        if (in_array($ext, $allowed)) {
            if ($file_size <= 5 * 1024 * 1024) {
                $new_filename = time() . '_' . uniqid() . '.' . $ext;
                $upload_path = 'assets/uploads/' . $new_filename;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    // Delete old image if exists
                    if ($product['image'] && file_exists($product['image'])) {
                        unlink($product['image']);
                    }
                    $image = $upload_path;
                }
            } else {
                $_SESSION['error'] = "Image size must be less than 5MB";
            }
        } else {
            $_SESSION['error'] = "Only JPG, PNG, GIF, and WEBP images are allowed";
        }
    }
    
    $update = $pdo->prepare("UPDATE products SET name=?, price=?, description=?, image=? WHERE id=?");
    $update->execute([$name, $price, $description, $image, $id]);
    
    $_SESSION['success'] = "Product updated successfully!";
    header("Location: products.php");
    exit();
}

include 'header.php';
?>

<div class="form-container">
    <h1>Edit Product</h1>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Product Name:</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
        </div>
        <div class="form-group">
            <label>Price ($):</label>
            <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required>
        </div>
        <div class="form-group">
            <label>Description:</label>
            <textarea name="description" rows="5" required><?php echo htmlspecialchars($product['description']); ?></textarea>
        </div>
        <div class="form-group">
            <label>Current Image:</label>
            <?php if($product['image'] && file_exists($product['image'])): ?>
                <div class="current-image">
                    <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                    <p><small>Current image</small></p>
                </div>
            <?php else: ?>
                <p>No image uploaded</p>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label>Change Image (optional):</label>
            <input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp">
            <small style="color: #7f8c8d;">Supported formats: JPG, PNG, GIF, WEBP (Max 5MB)</small>
        </div>
        <button type="submit" class="btn-primary">Update Product</button>
        <a href="products.php" class="btn-secondary">Cancel</a>
    </form>
</div>

<style>
.form-container {
    max-width: 600px;
    margin: 2rem auto;
    background: white;
    padding: 2rem;
    border-radius: 12px;
    border: 1px solid #ecf0f1;
}

.form-container h1 {
    text-align: center;
    margin-bottom: 2rem;
    color: #2c3e50;
}

.current-image {
    text-align: center;
    margin: 1rem 0;
}

.current-image img {
    max-width: 200px;
    max-height: 200px;
    border-radius: 8px;
    border: 1px solid #ecf0f1;
}

small {
    display: block;
    margin-top: 0.5rem;
    font-size: 0.8rem;
    color: #7f8c8d;
}
</style>

<?php include 'footer.php'; ?>