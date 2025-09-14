<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Perfume Peak - Luxury Perfumes</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <script>
        // Function to redirect to admin login page on double click
        function redirectToAdmin() {
            window.location.href = 'login.php'; // Redirect to admin login page
        }
    </script>
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <div class="container">
                <a href="index.php" class="logo" ondblclick="redirectToAdmin()">
                    <span class="logo-icon">P</span>
                    <span class="logo-text">erfume Peak</span>
                </a>
                
                <div class="nav-menu" id="navMenu">
                    <a href="index.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Home</a>
                    <a href="about.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>">About Us</a>
                    <div class="dropdown">
                        <a href="#" class="nav-link dropdown-toggle">Perfume <i class="fas fa-chevron-down"></i></a>
                        <div class="dropdown-menu">
                            <a href="category.php?cat=men" class="dropdown-item">Men</a>
                            <a href="category.php?cat=women" class="dropdown-item">Women</a>
                        </div>
                    </div>
                    <a href="cart.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'cart.php' ? 'active' : ''; ?>">Cart</a>
                    <a href="contact.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>">Contact Us</a>
                </div>
                
                <div class="hamburger" id="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </nav>
    </header>

    <!-- Fixed Cart Icon at Bottom -->
    <div class="cart-icon">
        <a href="cart.php">
            <i class="fas fa-shopping-cart"></i>
            <span class="cart-count">
                <?php echo count($_SESSION['cart'] ?? []); ?>
            </span>
        </a>
    </div>

    <style>
        /* Fixed Cart Icon at the Bottom */
        .cart-icon {
            position: fixed;
            bottom: 20px; /* Move to the bottom */
            right: 20px;
            background-color: #fff;
            padding: 10px;
            border-radius: 50%;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .cart-icon a {
            color: #333;
            font-size: 20px;
        }

        .cart-count {
            position: absolute;
            top: 0;
            right: 0;
            background-color: red;
            color: white;
            font-size: 12px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            text-align: center;
            line-height: 18px;
        }
    </style>
</body>
</html>
