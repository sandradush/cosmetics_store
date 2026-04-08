<?php
require_once 'inc/config.php';
require_once 'inc/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $image = '';
    
    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $file_size = $_FILES['image']['size'];
        
        // Validate file type
        if (in_array($ext, $allowed)) {
            // Validate file size (max 5MB)
            if ($file_size <= 5 * 1024 * 1024) {
                $new_filename = time() . '_' . uniqid() . '.' . $ext;
                $upload_path = 'assets/uploads/' . $new_filename;
                
                // Create directory if not exists
                if (!is_dir('assets/uploads')) {
                    mkdir('assets/uploads', 0777, true);
                }
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    $image = $upload_path;
                } else {
                    $_SESSION['error'] = "Failed to upload image";
                }
            } else {
                $_SESSION['error'] = "Image size must be less than 5MB";
            }
        } else {
            $_SESSION['error'] = "Only JPG, PNG, GIF, and WEBP images are allowed";
        }
    }
    
    $stmt = $pdo->prepare("INSERT INTO products (name, price, description, image, created_by) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$name, $price, $description, $image, $_SESSION['user_id']]);
    
    $_SESSION['success'] = "Product added successfully!";
    header("Location: products.php");
    exit();
}

include 'header.php';
?>

<div class="form-container">
    <h1>Add New Product</h1>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Product Name:</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>Price ($):</label>
            <input type="number" step="0.01" name="price" required>
        </div>
        <div class="form-group">
            <label>Description:</label>
            <textarea name="description" rows="5" required></textarea>
        </div>
        <div class="form-group">
            <label>Product Image:</label>
            <input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp">
            <small style="color: #7f8c8d;">Supported formats: JPG, PNG, GIF, WEBP (Max 5MB)</small>
        </div>
        <button type="submit" class="btn-primary">Add Product</button>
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

small {
    display: block;
    margin-top: 0.5rem;
    font-size: 0.8rem;
}
</style>

<?php include 'footer.php'; ?>