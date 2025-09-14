<?php
session_start();
require_once 'perfume.php';

$perfume = new Perfume();
$featured_perfumes = $perfume->getAll(null, true);
$categories = $perfume->getCategories();

$pageTitle = 'Home';
include 'header.php';
?>
<link rel="stylesheet" href="style.css">

<main>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-bg">
            <img src="pexels-rethaferguson-3059609.jpg" alt="Ibrahim Al Qurashi Special Perfume">
        </div>
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">
                    <span class="hero-subtitle">Welcome to</span>
                    ThePeak Collection
                </h1>
                <p class="hero-description">Discover the art of luxury fragrance with our curated collection of premium perfumes. Each scent tells a story of elegance and sophistication.</p>
                <a href="category.php" class="btn btn-primary">Explore Collection</a>
            </div>
        </div>
        <div class="scroll-indicator">
            <div class="scroll-arrow"></div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <div class="features-grid">
                
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3>24/7 Support</h3>
                    <p>Our dedicated team is available around the clock to assist you with your fragrance journey.</p>
              
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Quality Guarantee</h3>
                    <p>Every fragrance is crafted with premium ingredients and backed by our quality guarantee.</p>
                   
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="stats-grid">
              
                <div class="stat-item">
                    <div class="stat-number">100+</div>
                    <div class="stat-label">Happy Customers</div>
                </div>
                
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="featured-products">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Featured</h2>
                <h3 class="section-subtitle">The Perfection</h3>
                <p class="section-description">Discover our hand-picked selection of the finest fragrances, crafted for those who appreciate the art of luxury.</p>
            </div>
            
            <div class="products-grid">
                <?php foreach ($featured_perfumes as $product): ?>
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
        </div>
    </section>
<!-- About Section -->
<section class="about-section">
    <div class="container">
        <div class="about-content">
            <div class="about-image">
                <img src="https://images.pexels.com/photos/1190829/pexels-photo-1190829.jpeg" alt="The New Fresh Sensation">
            </div>
            <div class="about-text">
                <h2 class="about-title">About Perfumes</h2>
                <h3 class="about-subtitle">The New Fresh Sensation</h3>
                <p>Experience the pinnacle of luxury with our newest fragrance collection. Each scent is meticulously crafted using the finest ingredients sourced from around the world, creating an olfactory masterpiece that captures elegance and sophistication in every drop.</p>
                <a href="about.php" class="btn btn-outline">Learn More</a>
            </div>
        </div>
    </div>
</section>


    <!-- Benefits Section -->
    <section class="benefits">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Benefit</h2>
                <h3 class="section-subtitle">Perks & Benefits</h3>
            </div>
            
            <div class="benefits-grid">
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <h4>Quick Payment</h4>
                    <p>Secure and fast payment processing with multiple payment options for your convenience.</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-tag"></i>
                    </div>
                    <h4>Affordable Prices</h4>
                    <p>Luxury fragrances at competitive prices, making premium scents accessible to everyone.</p>
                </div>
                
                <div class="benefit-card">
                    <div class="benefit-icon">
                        <i class="fas fa-percent"></i>
                    </div>
                    <h4>Big Deals</h4>
                    <p>Exclusive discounts and seasonal offers on our most popular fragrance collections.</p>
                </div>
            </div>
        </div>
    </section>

</main>

<?php include 'footer.php'; ?>