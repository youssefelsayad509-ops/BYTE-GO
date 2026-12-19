
<?php
session_start();

require_once 'config/database.php';

// Initialize cart
if (!isset($_SESSION["cart"]) || !is_array($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

// Update or remove cart products
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";
    $product_id = filter_input(INPUT_POST, "product_id", FILTER_VALIDATE_INT);

    if ($product_id && isset($_SESSION["cart"][$product_id])) {

        if ($action === "increase") {
            $_SESSION["cart"][$product_id]++;

        } elseif ($action === "decrease") {

            $_SESSION["cart"][$product_id]--;

            if ($_SESSION["cart"][$product_id] < 1) {
                unset($_SESSION["cart"][$product_id]);
            }

        } elseif ($action === "remove") {
            unset($_SESSION["cart"][$product_id]);
        }
    }

    header("Location: cart.php");
    exit;
}


// Get products from database
$cart = $_SESSION["cart"];
$products = [];

if (!empty($cart)) {

    $ids = array_keys($cart);

    $placeholders = implode(",", array_fill(0, count($ids), "?"));

    $stmt = $pdo->prepare("
        SELECT id, name, description, price, image
        FROM products
        WHERE id IN ($placeholders)
    ");

    $stmt->execute($ids);

    $products = $stmt->fetchAll();
}


// Calculate totals
$subtotal = 0;
$cart_count = array_sum($_SESSION["cart"]);

foreach ($products as $product) {
    $quantity = (int) $_SESSION["cart"][$product["id"]];
    $subtotal += (float) $product["price"] * $quantity;
}

$delivery = $subtotal > 0 ? 30 : 0;
$total = $subtotal + $delivery;

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Cart | BITE&GO</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

<header class="navbar">

    <a href="index.php" class="logo">
        BITE&GO.
    </a>

    <nav class="nav-links">
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="login.php">Login</a>
        <a href="cart.php" class="active">My Cart</a>
    </nav>

    <a href="cart.php" class="cart-button">
        My Cart <span><?php echo $cart_count; ?></span>
    </a>

</header>


<main class="cart-page">

    <section class="cart-heading">
        <p>YOUR ORDER</p>
        <h1>MY CART</h1>
        <span>Review your delicious choices before checkout.</span>
    </section>


    <div class="cart-layout">

        <section class="cart-items">

            <?php if (empty($products)): ?>

                <div class="empty-cart">
                    <h2>Your cart is empty.</h2>
                    <p>Discover something delicious from our menu.</p>

                    <a href="menu.php" class="checkout-button">
                        EXPLORE MENU
                    </a>
                </div>

            <?php else: ?>

                <?php foreach ($products as $product): ?>

                    <?php
                        $id = (int) $product["id"];
                        $name = htmlspecialchars($product["name"]);
                        $description = htmlspecialchars($product["description"] ?? "");
                        $image = htmlspecialchars($product["image"] ?? "");
                        $price = (float) $product["price"];
                        $quantity = (int) $_SESSION["cart"][$id];
                    ?>

                    <div class="cart-item" data-price="<?php echo $price; ?>">

                        <?php if (!empty($image)): ?>
                            <img src="<?php echo $image; ?>" alt="<?php echo $name; ?>">
                        <?php endif; ?>

                        <div class="cart-item-info">

                            <h3><?php echo $name; ?></h3>

                            <p><?php echo $description; ?></p>

                            <strong>
                                EGP <?php echo number_format($price, 2); ?>
                            </strong>

                        </div>


                        <div class="cart-controls">

                            <form method="POST" action="cart.php">
                                <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                                <input type="hidden" name="action" value="decrease">

                                <button type="submit">−</button>
                            </form>

                            <span class="quantity">
                                <?php echo $quantity; ?>
                            </span>

                            <form method="POST" action="cart.php">
                                <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                                <input type="hidden" name="action" value="increase">

                                <button type="submit">+</button>
                            </form>

                        </div>


                        <form method="POST" action="cart.php">

                            <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                            <input type="hidden" name="action" value="remove">

                            <button type="submit" class="remove-button">
                                Remove
                            </button>

                        </form>

                    </div>

                <?php endforeach; ?>


                <a href="menu.php" class="continue-shopping">
                    ← Continue Shopping
                </a>

            <?php endif; ?>

        </section>


        <aside class="cart-summary">

            <h2>ORDER SUMMARY</h2>

            <div class="summary-row">

                <span>Subtotal</span>

                <span id="subtotal">
                    EGP <?php echo number_format($subtotal, 2); ?>
                </span>

            </div>


            <div class="summary-row">

                <span>Delivery</span>

                <span>
                    EGP <?php echo number_format($delivery, 2); ?>
                </span>

            </div>


            <div class="summary-total">

                <span>Total</span>

                <strong id="total">
                    EGP <?php echo number_format($total, 2); ?>
                </strong>

            </div>


            <?php if (!empty($products)): ?>

                <a href="checkout.php" class="checkout-button">
                    PROCEED TO CHECKOUT
                </a>

            <?php else: ?>

                <a href="menu.php" class="checkout-button">
                    START ORDERING
                </a>

            <?php endif; ?>

        </aside>

    </div>

</main>


<footer class="footer">

    <p>© 2026 BITE&GO. All Rights Reserved.</p>

</footer>

</body>
</html>
