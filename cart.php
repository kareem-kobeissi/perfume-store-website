<?php
session_start();
require_once 'perfume.php';

$perfume = new Perfume();

// Fetch products from the cart session
$cart = $_SESSION['cart'] ?? [];

if (isset($_GET['remove_id'])) {
    $remove_id = $_GET['remove_id'];
    $_SESSION['cart'] = array_filter($_SESSION['cart'], function($id) use ($remove_id) {
        return $id != $remove_id;
    });
    // Re-index array after removal
    $_SESSION['cart'] = array_values($_SESSION['cart']);
    header('Location: cart.php');
    exit();
}

if (empty($cart)) {
    $cart_empty = true; // Flag for empty cart
} else {
    // Get product details for the cart items
    $cart_items = [];
    foreach ($cart as $product_id) {
        $cart_items[] = $perfume->getById($product_id);
    }

    // Generate cart items message for WhatsApp
    $cart_message = "Cart items:\n";
    foreach ($cart_items as $item) {
        $cart_message .= $item['name'] . " - $" . number_format($item['price'], 2) . "\n";
    }
    $cart_message = urlencode($cart_message); // URL encode the message for WhatsApp
}

$pageTitle = "Shopping Cart";
include 'header.php';  // Include header file
?>

<main>
    <section class="cart-page">
        <div class="container">
            <br>
            <br>
            <h2>Your Cart</h2>
            
            <?php if (isset($cart_empty) && $cart_empty): ?>
                <p class="empty-cart-message">Your cart is empty!</p>
            <?php else: ?>
                <div class="cart-items">
                    <?php foreach ($cart_items as $item): ?>
                        <div class="cart-item">
                            <div class="cart-item-image">
                                <img src="assets/images/perfumes/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" />
                            </div>
                            <div class="cart-item-details">
                                <h4 class="cart-item-name"><?php echo htmlspecialchars($item['name']); ?></h4>
                                <p class="cart-item-category"><?php echo htmlspecialchars($item['category_name']); ?></p>
                                <p class="cart-item-price">$<?php echo number_format($item['price'], 2); ?></p>
                            </div>
                            <div class="cart-item-actions">
                                <a href="cart.php?remove_id=<?php echo $item['id']; ?>" class="btn btn-danger">Remove</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="cart-total">
                    <h3>Total: $<?php echo number_format(array_sum(array_map(function($item) { return $item['price']; }, $cart_items)), 2); ?></h3>
                    <!-- WhatsApp link to checkout with cart items -->
                    <a href="https://wa.me/+96178819370?text=<?php echo $cart_message; ?>" class="btn btn-primary">Proceed to Checkout</a>
                </div>
            <?php endif; ?>
            
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>

<style>
    /* Global Styles */
    body {
        background-color: #000;
        color: #fff;
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
    }

    .cart-page {
        padding: 50px 0;
        background-color: #121212;
    }

    .container {
        width: 90%;
        max-width: 1200px;
        margin: 0 auto;
    }

    h2 {
        text-align: center;
        font-size: 2.5em;
        margin-bottom: 20px;
        color: #fff;
    }

    .empty-cart-message {
        text-align: center;
        font-size: 1.5em;
        color: #aaa;
    }

    .cart-items {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .cart-item {
        display: flex;
        justify-content: space-between;
        background-color: #1f1f1f;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        align-items: center;
    }

    .cart-item-image img {
        max-width: 120px;
        max-height: 120px;
        border-radius: 10px;
        object-fit: cover;
    }

    .cart-item-details {
        flex: 1;
        padding-left: 20px;
    }

    .cart-item-name {
        font-size: 1.5em;
        font-weight: bold;
        margin-bottom: 10px;
        color: #fff;
    }

    .cart-item-category {
        font-size: 1.1em;
        color: #aaa;
        margin-bottom: 5px;
    }

    .cart-item-price {
        font-size: 1.2em;
        font-weight: bold;
        color: #fff;
    }

    .cart-item-actions {
        display: flex;
        align-items: center;
    }

    .cart-item-actions .btn-danger {
        background-color: #f44336;
        color: white;
        padding: 10px 15px;
        text-decoration: none;
        border-radius: 5px;
        font-size: 1em;
        cursor: pointer;
    }

    .cart-item-actions .btn-danger:hover {
        background-color: #d32f2f;
    }

    .cart-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: #1f1f1f;
        padding: 20px;
        margin-top: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    .cart-total h3 {
        font-size: 1.5em;
        font-weight: bold;
    }

    .cart-total .btn-primary {
        background-color:#B8941F;
        color: white;
        padding: 12px 20px;
        border-radius: 5px;
        font-size: 1.1em;
        cursor: pointer;
        border: none;
    }

    .cart-total .btn-primary:hover {
        background-color: #A78019;
    }

    /* Responsive Styles */
    @media screen and (max-width: 768px) {
        .cart-items {
            flex-direction: column;
        }

        .cart-item {
            flex-direction: column;
            align-items: flex-start;
        }

        .cart-item-details {
            padding-left: 0;
            padding-top: 10px;
        }

        .cart-total {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }

        .cart-total .btn-primary {
            width: 100%;
        }

        .cart-item-name {
            font-size: 1.2em;
        }

        .cart-item-category {
            font-size: 1em;
        }

        .cart-item-price {
            font-size: 1.1em;
        }
    }
</style>
