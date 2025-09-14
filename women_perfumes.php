<?php
// Start session to handle messages
session_start();

// Set the directory where women's perfume images are located
$dir_women = "women"; // Ensure this folder exists and contains the women's perfume images

// Get the list of images in the directory for women's perfumes
$images_women = scandir($dir_women);

// Filter out the '.' and '..' directories
$images_women = array_diff($images_women, array('.', '..'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Women's Perfumes</title>
    <style>
        /* Global Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        header {
            background-color: #333;
            color: white;
            padding: 20px 40px;
            text-align: center;
            width: 100%;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            font-size: 2.5em;
            margin: 0;
            color: #fff;
        }

        nav {
            display: flex;
            gap: 30px;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            padding: 8px 15px;
            font-size: 1em;
            font-weight: bold;
            transition: background-color 0.3s;
            border-radius: 5px;
        }

        nav a:hover {
            background-color: #f2f2f2;
            color: #333;
        }

        /* Main Section */
        main {
            margin-top: 80px; /* To avoid content being hidden behind the header */
            padding: 40px 20px;
            width: 100%;
            max-width: 1200px;
            text-align: center;
        }

        h2 {
            font-size: 2.5em;
            margin-bottom: 30px;
            color: #333;
        }

        /* Perfume Gallery */
        .perfume-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            padding: 20px;
            margin-top: 30px;
            width: 100%;
            max-width: 1200px;
        }

        .perfume-item {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            text-align: center;
            padding: 15px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .perfume-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .perfume-item img {
            width: 100%;
            height: auto;
            border-radius: 10px;
            object-fit: cover;
            transition: opacity 0.3s ease;
        }

        .perfume-item img:hover {
            opacity: 0.8;
        }

        .perfume-item h3 {
            font-size: 1.5em;
            margin-top: 15px;
            color: #4682b4;
        }

        .perfume-item p {
            font-size: 1.1em;
            margin-top: 10px;
            color: #333;
        }

        .price {
            font-size: 1.2em;
            color: #2e8b57;
            font-weight: bold;
            margin-top: 10px;
        }

        /* Back to Home Button */
        .back-home-btn {
            display: inline-block;
            margin-top: 30px;
            padding: 10px 20px;
            background-color: #333;
            color: #fff;
            text-decoration: none;
            font-size: 1.1em;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .back-home-btn:hover {
            background-color: #4863A0;
        }

        /* Footer Section */
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 20px 0;
            margin-top: 50px;
        }

        footer p {
            font-size: 0.9em;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            header h1 {
                font-size: 2em;
            }

            .perfume-gallery {
                grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            }

            .perfume-item h3 {
                font-size: 1.4em;
            }

            .perfume-item p {
                font-size: 1em;
            }

            .price {
                font-size: 1.1em;
            }

            .back-home-btn {
                font-size: 1em;
            }
        }

        @media (max-width: 480px) {
            header h1 {
                font-size: 1.6em;
            }

            .perfume-item h3 {
                font-size: 1.2em;
            }

            .perfume-item p {
                font-size: 0.9em;
            }

            .price {
                font-size: 1em;
            }

            .perfume-gallery {
                grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            }
        }
    </style>
</head>
<body>

<!-- Header Section -->
<header>
    <h1>Perfume Store</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="women_perfumes.php">Women's Perfumes</a>
    </nav>
</header>

<!-- Main Section -->
<main>
    <h2>Women's Perfumes Collection</h2>
    <div class="perfume-gallery">
        <?php if (count($images_women) > 0): ?>
            <?php foreach ($images_women as $image): ?>
                <div class="perfume-item">
                    <img src="women/<?php echo $image; ?>" alt="Women's Perfume">
                    <p><?php echo pathinfo($image, PATHINFO_FILENAME); ?></p>
                    <div class="price">$99.99</div> <!-- Price placeholder, you can replace it dynamically -->
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No women's perfumes found.</p>
        <?php endif; ?>
    </div>

    <a href="index.php" class="back-home-btn">Back to Home</a>
</main>

<!-- Footer Section -->
<footer>
    <p>&copy; <?php echo date("Y"); ?> Perfume Store. All rights reserved.</p>
</footer>

</body>
</html>
