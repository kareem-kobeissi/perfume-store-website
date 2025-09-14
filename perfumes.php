<?php
session_start();
require_once 'admin.php';
require_once 'perfume.php';

$admin = new Admin();

if (!$admin->isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$perfume = new Perfume();
$perfumes = $perfume->getAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Perfumes - Admin</title>
    <link rel="stylesheet" href="admin.css">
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
                <h1>Manage Perfumes</h1>
                <a href="add-perfume.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Add New Perfume
                </a>
            </div>

            <div class="admin-content">
                <div class="table-container">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($perfumes as $product): ?>
                            <tr>
                                <td>
                                    <img src="../assets/images/perfumes/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-thumb">
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                                    <?php if ($product['featured']): ?>
                                        <span class="badge badge-featured">Featured</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($product['category_name']); ?></td>
                                <td>
                                    <?php if ($product['sale_price']): ?>
                                        <span class="price-sale">$<?php echo number_format($product['sale_price'], 2); ?></span>
                                        <span class="price-original">$<?php echo number_format($product['price'], 2); ?></span>
                                    <?php else: ?>
                                        $<?php echo number_format($product['price'], 2); ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="stock <?php echo $product['stock'] > 0 ? 'in-stock' : 'out-of-stock'; ?>">
                                        <?php echo $product['stock']; ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-<?php echo $product['status']; ?>"><?php echo ucfirst($product['status']); ?></span>
                                </td>
                                <td><?php echo date('M j, Y', strtotime($product['created_at'])); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-secondary" target="_blank">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="edit-perfume.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="delete-perfume.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this perfume?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>