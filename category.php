<?php
session_start();
require_once 'perfume.php';

$perfume = new Perfume();
$category = $_GET['cat'] ?? null;

if ($category) {
    $perfumes = $perfume->getAll($category);
    $categories = $perfume->getCategories();
    
    // Find category name
    $categoryName = '';
    foreach ($categories as $cat) {
        if ($cat['slug'] == $category) {
            $categoryName = $cat['name'];
            break;
        }
    }
    
    if (!$categoryName) {
        header('Location: index.php');
        exit();
    }
} else {
    $perfumes = $perfume->getAll();
    $categoryName = 'All Perfumes';
}

$pageTitle = $categoryName . ' Perfumes';
include 'header.php';
?>
<link rel="stylesheet" href="style.css">
<main>
    <!-- Page Header -->
    <section class="page-header">
        <div class="page-header-bg">
            <img src="https://images.pexels.com/photos/1190829/pexels-photo-1190829.jpeg" alt="<?php echo $categoryName; ?>">
        </div>
        <div class="page-header-overlay"></div>
        <div class="container">
            <div class="page-header-content">
                <h1 class="page-title"><?php echo $categoryName; ?></h1>
                <p class="page-subtitle">Discover our exquisite collection of premium fragrances</p>
            </div>
        </div>
    </section>

    <!-- Category Navigation -->
    <section class="category-nav">
        <div class="container">
            <div class="category-links">
                <a href="category.php" class="category-link <?php echo !$category ? 'active' : ''; ?>">All</a>
                <a href="category.php?cat=men" class="category-link <?php echo $category == 'men' ? 'active' : ''; ?>">Men</a>
                <a href="category.php?cat=women" class="category-link <?php echo $category == 'women' ? 'active' : ''; ?>">Women</a>
                
            </div>
        </div>
    </section>

    <!-- Products Grid -->
    <section class="products-section">
        <div class="container">
            <?php if (empty($perfumes)): ?>
                <div class="empty-state">
                    <h3>No perfumes found</h3>
                    <p>There are currently no perfumes available in this category.</p>
                    <a href="index.php" class="btn btn-primary">Back to Home</a>
                </div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($perfumes as $product): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <img src="assets/images/perfumes/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <div class="product-overlay">
                                <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-secondary">View Details</a>
                            </div>
                            <?php if ($product['sale_price']): ?>
                            <div class="sale-badge">
                                <?php 
                                $discount = round((($product['price'] - $product['sale_price']) / $product['price']) * 100);
                                echo $discount . '% OFF';
                                ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <h4 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h4>
                            <p class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></p>
                            <div class="product-price">
                                <?php if ($product['sale_price']): ?>
                                    <span class="current-price">$<?php echo number_format($product['sale_price'], 2); ?></span>
                                    <span class="original-price">$<?php echo number_format($product['price'], 2); ?></span>
                                <?php else: ?>
                                    <span class="current-price">$<?php echo number_format($product['price'], 2); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>