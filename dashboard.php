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
$categories = $perfume->getCategories();

// Stats
$total_perfumes = count($perfumes);
$active_perfumes = count(array_filter($perfumes, function($p) { return $p['status'] == 'active'; }));
$featured_perfumes = count(array_filter($perfumes, function($p) { return $p['featured'] == 1; }));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Grance</title>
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
                <a href="dashboard.php" class="nav-link active">
                    <i class="fas fa-tachometer-alt"></i>
                    Dashboard
                </a>
                <a href="perfumes.php" class="nav-link">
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
                <h1>Dashboard</h1>
                <div class="admin-user">
                    <i class="fas fa-user-circle"></i>
                    Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                </div>
            </div>

            <div class="dashboard-content">
                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-spray-can"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $total_perfumes; ?></h3>
                            <p>Total Perfumes</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $active_perfumes; ?></h3>
                            <p>Active Products</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $featured_perfumes; ?></h3>
                            <p>Featured Items</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-tags"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo count($categories); ?></h3>
                            <p>Categories</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Perfumes -->
                <div class="dashboard-section">
                    <div class="section-header">
                        <h2>Recent Perfumes</h2>
                        <a href="perfumes.php" class="btn btn-secondary">View All</a>
                    </div>
                    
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
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $recent_perfumes = array_slice($perfumes, 0, 5);
                                foreach ($recent_perfumes as $product): 
                                ?>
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
                                    <td>
                                        <div class="action-buttons">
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

                <!-- Quick Actions -->
                <div class="dashboard-section">
                    <h2>Quick Actions</h2>
                    <div class="quick-actions">
                        <a href="add-perfume.php" class="quick-action-card">
                            <i class="fas fa-plus"></i>
                            <h3>Add New Perfume</h3>
                            <p>Create a new product listing</p>
                        </a>
                        
                        <a href="perfumes.php" class="quick-action-card">
                            <i class="fas fa-list"></i>
                            <h3>Manage Perfumes</h3>
                            <p>View and edit all products</p>
                        </a>
                        
                        <a href="index.php" class="quick-action-card">
                            <i class="fas fa-eye"></i>
                            <h3>View Website</h3>
                            <p>See how your site looks</p>
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>