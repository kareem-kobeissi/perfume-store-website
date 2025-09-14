<?php
$pageTitle = 'About Us';
include 'header.php';
?>
<link rel="stylesheet" href="style.css">
<main>
    <!-- About Hero -->
    <section class="about-hero">
        <div class="about-hero-bg">
            <img src="https://images.pexels.com/photos/965989/pexels-photo-965989.jpeg" alt="About Grance">
        </div>
        <div class="about-hero-overlay"></div>
        <div class="container">
            <div class="about-hero-content">
                <h1 class="about-hero-title">About Us</h1>
                <p class="about-hero-subtitle">The art of luxury fragrance</p>
            </div>
        </div>
    </section>

    <!-- About Story -->
<section class="about-story">
    <div class="container">
        <div class="about-content">
            <div class="about-text">
                <h2>Our Story</h2>
                <p>Founded with a passion for exceptional fragrances, Grance has been crafting luxury perfumes for over 13 years. Our journey began with a simple belief: that fragrance is an art form that deserves to be celebrated.</p>
                
                <p>Every bottle of Grance perfume represents hours of meticulous craftsmanship, using only the finest ingredients sourced from the world's most renowned fragrance houses. Our master perfumers blend traditional techniques with modern innovation to create scents that are both timeless and contemporary.</p>
                
                <p>Today, we're proud to offer an extensive collection of over 20 unique fragrances, each designed to evoke emotion and create lasting memories. From fresh and light everyday scents to bold and sophisticated evening fragrances, our collection caters to every personality and occasion.</p>
            </div>
            
            <div class="about-image">
                <img src="https://images.pexels.com/photos/1190829/pexels-photo-1190829.jpeg" alt="Grance Perfumes">
            </div>
        </div>
    </div>
</section>

    <!-- Values Section -->
    <section class="values-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Our Values</h2>
                <p class="section-description">What drives us every day</p>
            </div>
            
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-gem"></i>
                    </div>
                    <h3>Quality</h3>
                    <p>We never compromise on quality. Every ingredient is carefully selected and every fragrance is meticulously tested to ensure perfection.</p>
                </div>
                
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>Sustainability</h3>
                    <p>We're committed to sustainable practices, from ethical sourcing to eco-friendly packaging, protecting the environment for future generations.</p>
                </div>
                
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-palette"></i>
                    </div>
                    <h3>Artistry</h3>
                    <p>Each fragrance is a work of art, carefully composed by our master perfumers to create unique olfactory experiences.</p>
                </div>
            </div>
        </div>
    </section>

</main>

<?php include 'footer.php'; ?>