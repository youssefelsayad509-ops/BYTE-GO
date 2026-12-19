<?php
session_start();

require_once 'config/database.php';

// Initialize cart
if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

// Add product to cart
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_to_cart"])) {

    // Customer must be logged in
    if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "customer") {
        header("Location: login.php");
        exit;
    }

    $product_id = filter_input(INPUT_POST, "product_id", FILTER_VALIDATE_INT);

    if ($product_id) {
        $stmt = $pdo->prepare("SELECT id FROM products WHERE id = ?");
        $stmt->execute([$product_id]);

        $product = $stmt->fetch();

        if ($product) {
            if (isset($_SESSION["cart"][$product_id])) {
                $_SESSION["cart"][$product_id]++;
            } else {
                $_SESSION["cart"][$product_id] = 1;
            }
        }
    }

    header("Location: menu.php?added=1");
    exit;
}

// Get all products with their categories
$stmt = $pdo->query("
    SELECT
        products.id,
        products.name,
        products.description,
        products.price,
        products.image,
        categories.name AS category_name
    FROM products
    INNER JOIN categories
        ON products.category_id = categories.id
    ORDER BY products.id DESC
");

$products = $stmt->fetchAll();

// Organize products by category
$menu = [
    "Pizza" => [],
    "Burgers" => [],
    "Drinks" => []
];

foreach ($products as $product) {
    $category = ucfirst(strtolower(trim($product["category_name"])));

    if (isset($menu[$category])) {
        $menu[$category][] = $product;
    }
}

// Cart count
$cart_count = array_sum($_SESSION["cart"]);


// Display product card
function displayProducts($products) {

    if (empty($products)) {
        echo '<p>Our collection is coming soon.</p>';
        return;
    }

    echo '<div class="food-grid">';

    foreach ($products as $product) {

        $id = (int) $product["id"];
        $name = htmlspecialchars($product["name"]);
        $price = number_format((float) $product["price"], 2);
        $image = htmlspecialchars($product["image"] ?? "");
        $description = htmlspecialchars($product["description"] ?? "");
        $category = htmlspecialchars(strtoupper($product["category_name"]));

        echo '
        <div class="food-card">';

        if (!empty($image)) {
            echo '<img src="' . $image . '" alt="' . $name . '">';
        }

        echo '
            <div class="food-info">

                <span class="food-category">' . $category . '</span>

                <h3>' . $name . '</h3>';

        if (!empty($description)) {
            echo '<p>' . $description . '</p>';
        }

        echo '
                <div class="food-bottom">

                    <span class="price">EGP ' . $price . '</span>

                    <form method="POST" action="menu.php">
                        <input type="hidden" name="product_id" value="' . $id . '">
                        <button type="submit" name="add_to_cart" class="add-button">+</button>
                    </form>

                </div>
            </div>
        </div>';
    }

    echo '</div>';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BITE&GO | Our Menu</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>

<body>

<header class="navbar">

    <a href="index.php" class="logo">
        BITE<span>&</span>GO<span class="logo-dot">.</span>
    </a>

    <nav class="nav-links">
        <a href="index.php">Home</a>
        <a href="menu.php" class="active">Menu</a>
        <a href="login.php">Login</a>
    </nav>

    <a href="cart.php" class="cart-button">
        My Cart <span><?php echo $cart_count; ?></span>
    </a>

</header>

<main>

    <section class="popular">

        <div class="section-heading">
            <div>
                <span class="small-label">FRESH FOOD EVERY DAY</span>
                <h2>Explore Our Menu</h2>
                <p>Discover your favorite meals at BITE&GO.</p>
            </div>
        </div>

        <?php if (isset($_GET["added"])): ?>
            <p class="success-message">Product added to your cart successfully!</p>
        <?php endif; ?>

        <div class="category-grid">

            <a href="#pizza" class="category-card">
                <div class="category-icon">🍕</div>
                <h3>Pizza</h3>
                <span>Fresh & Cheesy</span>
            </a>

            <a href="#burgers" class="category-card">
                <div class="category-icon">🍔</div>
                <h3>Burgers</h3>
                <span>Juicy & Delicious</span>
            </a>

            <a href="#drinks" class="category-card">
                <div class="category-icon">🥤</div>
                <h3>Drinks</h3>
                <span>Cold & Refreshing</span>
            </a>

        </div>

    </section>


    <!-- PIZZA -->

    <section class="popular" id="pizza">

        <div class="section-heading">
            <div>
                <span class="small-label">FRESHLY BAKED</span>
                <h2>Pizza</h2>
            </div>
        </div>

        <?php displayProducts($menu["Pizza"]); ?>

    </section>


    <!-- BURGERS -->

    <section class="popular" id="burgers">

        <div class="section-heading">
            <div>
                <span class="small-label">JUICY & DELICIOUS</span>
                <h2>Burgers</h2>
            </div>
        </div>

        <?php displayProducts($menu["Burgers"]); ?>

    </section>


    <!-- DRINKS -->

    <section class="popular" id="drinks">

        <div class="section-heading">
            <div>
                <span class="small-label">COLD & REFRESHING</span>
                <h2>Drinks</h2>
            </div>
        </div>

        <?php displayProducts($menu["Drinks"]); ?>

    </section>

</main>


<footer class="footer">

    <a href="index.php" class="logo">
        BITE<span>&</span>GO<span class="logo-dot">.</span>
    </a>

    <p>Good Food. Good Mood. That's BITE&GO.</p>

    <span>© 2026 BITE&GO. All Rights Reserved.</span>

</footer>

</body>
</html>