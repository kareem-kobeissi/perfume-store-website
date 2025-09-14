<?php
session_start();
require_once 'admin.php';
require_once 'perfume.php';

$admin = new Admin();

if (!$admin->isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: perfumes.php');
    exit();
}

$perfume = new Perfume();
$product = $perfume->getById($id);
$categories = $perfume->getCategories();

if (!$product) {
    header('Location: perfumes.php');
    exit();
}

$success = '';
$error = '';

if ($_POST) {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $sale_price = floatval($_POST['sale_price'] ?? 0) ?: null;
    $category_id = intval($_POST['category_id'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);
    $featured = isset($_POST['featured']) ? 1 : 0;
    
    if ($name && $description && $price > 0 && $category_id) {
        $data = [
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'sale_price' => $sale_price,
            'category_id' => $category_id,
            'stock' => $stock,
            'featured' => $featured
        ];
        
        // Handle image upload if provided
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $image = $_FILES['image'];
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            
            if (in_array($image['type'], $allowed_types)) {
                $extension = pathinfo($image['name'], PATHINFO_EXTENSION);
                $filename = uniqid() . '.' . $extension;
                $upload_path = '../assets/images/perfumes/' . $filename;
                
                if (move_uploaded_file($image['tmp_name'], $upload_path)) {
                    // Delete old image
                    if (file_exists('../assets/images/perfumes/' . $product['image'])) {
                        unlink('../assets/images/perfumes/' . $product['image']);
                    }
                    $data['image'] = $filename;
                } else {
                    $error = 'Failed to upload image';
                }
            } else {
                $error = 'Invalid image format. Please use JPG, PNG, or GIF.';
            }
        }
        
        if (!$error && $perfume->update($id, $data)) {
            $success = 'Perfume updated successfully!';
            // Refresh product data
            $product = $perfume->getById($id);
        } else if (!$error) {
            $error = 'Failed to update perfume';
        }
    } else {
        $error = 'Please fill in all required fields';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Perfume - Admin</title>
    <link rel="stylesheet" href=" admin.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="admin-page">
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <a href="../index.php" class="logo">
                    <span class="logo-icon">G</span>
                    <span class="logo-text">rance</span>
                </a>
            </div>
            
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-link">
                    <i class="fas fa-tachometer-alt"></i>
                    Dashboard
                </a>
                <a href="perfumes.php" class="nav-link active">
                    <i class="fas fa-spray-can"></i>
                    Perfumes
                </a>
                <a href="add-perfume.php" class="nav-link">
                    <i class="fas fa-plus"></i>
                    Add Perfume
                </a>
                <a href="../index.php" class="nav-link">
                    <i class="fas fa-globe"></i>
                    View Website
                </a>
                <a href="logout.php" class="nav-link logout">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <div class="admin-header">
                <h1>Edit Perfume</h1>
                <a href="perfumes.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Back to Perfumes
                </a>
            </div>

            <div class="admin-content">
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <div class="form-container">
                    <form method="POST" enctype="multipart/form-data" class="admin-form">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="name">Perfume Name *</label>
                                <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($product['name']); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="category_id">Category *</label>
                                <select id="category_id" name="category_id" required>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category['id']; ?>" <?php echo ($product['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($category['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="price">Regular Price ($) *</label>
                                <input type="number" id="price" name="price" step="0.01" required value="<?php echo $product['price']; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="sale_price">Sale Price ($)</label>
                                <input type="number" id="sale_price" name="sale_price" step="0.01" value="<?php echo $product['sale_price']; ?>">
                                <small>Leave empty if not on sale</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="stock">Stock Quantity *</label>
                                <input type="number" id="stock" name="stock" required value="<?php echo $product['stock']; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="image">Product Image</label>
                                <input type="file" id="image" name="image" accept="image/*">
                                <small>Leave empty to keep current image</small>
                                
                                <div class="current-image">
                                    <img src="../assets/images/perfumes/<?php echo htmlspecialchars($product['image']); ?>" alt="Current Image" style="max-width: 150px; margin-top: 10px;">
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Description *</label>
                            <textarea id="description" name="description" rows="4" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="featured" value="1" <?php echo $product['featured'] ? 'checked' : ''; ?>>
                                <span class="checkmark"></span>
                                Featured Product
                            </label>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i>
                                Update Perfume
                            </button>
                            <a href="perfumes.php" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>