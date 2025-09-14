<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Men's Perfumes</title>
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
            padding: 20px;
            text-align: center;
            width: 100%;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        header h1 {
            font-size: 2.5em;
            margin: 0;
        }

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

        footer {
            background-color: #333;
            color: white;
            padding: 15px;
            text-align: center;
            margin-top: 40px;
            width: 100%;
        }
    </style>
</head>
<body>

<header>
    <h1>Men's Perfumes</h1>
</header>

<div class="perfume-gallery">
    <!-- Perfume items will be displayed here dynamically -->
    <?php
    $dir = "men_perfumes"; // Folder containing perfume images
    $images = scandir($dir);
    $excluded_files = array('.', '..');

    foreach ($images as $image) {
        if (!in_array($image, $excluded_files)) {
            // Define perfume name and price based on the image name (this is just an example logic)
            $perfumeName = pathinfo($image, PATHINFO_FILENAME);
            $price = rand(50, 200); // For demo, assigning random price. You can modify this logic as needed.

            echo '<div class="perfume-item">';
            echo '<img src="' . $dir . '/' . $image . '" alt="' . $perfumeName . '">';
            echo '<h3>' . $perfumeName . '</h3>';
            echo '<p>A premium fragrance for men</p>';
            echo '<div class="price">$' . number_format($price, 2) . '</div>';
            echo '</div>';
        }
    }
    ?>
</div>

<footer>
    <p>&copy; <script>document.write(new Date().getFullYear());</script> MarineEscape. All rights reserved.</p>
</footer>

</body>
</html>
