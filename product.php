<?php
session_start();
require_once 'perfume.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit();
}

$perfume = new Perfume();
$product = $perfume->getById($id);

if (!$product) {
    header('Location: index.php');
    exit();
}

$pageTitle = $product['name'];
include 'header.php';

// Add to Cart Logic
if (isset($_POST['add_to_cart'])) {
    if ($product['stock'] > 0) {
        $cart = $_SESSION['cart'] ?? [];
        $cart[] = $product['id'];
        $_SESSION['cart'] = $cart;
        echo "<script>alert('Product added to cart!');</script>";
    }
}

// Add to Wishlist Logic
if (isset($_POST['add_to_wishlist'])) {
    $wishlist = $_SESSION['wishlist'] ?? [];
    $wishlist[] = $product['id'];
    $_SESSION['wishlist'] = $wishlist;
    echo "<script>alert('Product added to wishlist!');</script>";
}
?>

<main>
    <!-- Product Detail -->
    <section class="product-detail">
        <div class="container">
            <div class="product-detail-content">
                <div class="product-image-section">
                    <div class="product-main-image">
                        <img src="assets/images/perfumes/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <?php if ($product['sale_price']): ?>
                        <div class="sale-badge">
                            <?php 
                            $discount = round((($product['price'] - $product['sale_price']) / $product['price']) * 100);
                            echo $discount . '% OFF';
                            ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="product-info-section">
                    <div class="product-meta">
                        <span class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></span>
                        <div class="product-stock <?php echo $product['stock'] > 0 ? 'in-stock' : 'out-of-stock'; ?>">
                            <?php echo $product['stock'] > 0 ? 'In Stock' : 'Out of Stock'; ?>
                        </div>
                    </div>
                    
                    <h1 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h1>
                    
                    <div class="product-price">
                        <?php if ($product['sale_price']): ?>
                            <span class="current-price">$<?php echo number_format($product['sale_price'], 2); ?></span>
                            <span class="original-price">$<?php echo number_format($product['price'], 2); ?></span>
                            <span class="savings">
                                Save $<?php echo number_format($product['price'] - $product['sale_price'], 2); ?>
                            </span>
                        <?php else: ?>
                            <span class="current-price">$<?php echo number_format($product['price'], 2); ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="product-description">
                        <h3>Description</h3>
                        <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                    </div>
                    
                    <div class="product-actions">
                        <form method="post">
                            <button class="btn btn-primary" <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?> name="add_to_cart">
                                <i class="fas fa-shopping-cart"></i>
                                <?php echo $product['stock'] > 0 ? 'Add to Cart' : 'Out of Stock'; ?>
                            </button>
                        </form>
                        
                     
                    </div>
                 
                </div>
            </div>
        </div>
    </section>

    <!-- Related Products -->
    <section class="related-products">
        <div class="container">
            <h2 class="section-title">Related Products</h2>
            <div class="products-grid">
                <?php 
                $related_products = $perfume->getAll($product['category_name']);
                $related_products = array_filter($related_products, function($p) use ($product) {
                    return $p['id'] != $product['id'];
                });
                $related_products = array_slice($related_products, 0, 3);
                
                foreach ($related_products as $related): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="assets/images/perfumes/<?php echo htmlspecialchars($related['image']); ?>" alt="<?php echo htmlspecialchars($related['name']); ?>">
                        <div class="product-overlay">
                            <a href="product.php?id=<?php echo $related['id']; ?>" class="btn btn-secondary">View Details</a>
                        </div>
                        <?php if ($related['sale_price']): ?>
                        <div class="sale-badge">
                            <?php 
                            $discount = round((($related['price'] - $related['sale_price']) / $related['price']) * 100);
                            echo $discount . '% OFF';
                            ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <h4 class="product-name"><?php echo htmlspecialchars($related['name']); ?></h4>
                        <p class="product-category"><?php echo htmlspecialchars($related['category_name']); ?></p>
                        <div class="product-price">
                            <?php if ($related['sale_price']): ?>
                                <span class="current-price">$<?php echo number_format($related['sale_price'], 2); ?></span>
                                <span class="original-price">$<?php echo number_format($related['price'], 2); ?></span>
                            <?php else: ?>
                                <span class="current-price">$<?php echo number_format($related['price'], 2); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>
