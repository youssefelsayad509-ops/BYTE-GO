<?php
session_start();

require_once 'config/database.php';

// Customer login required
if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "customer") {
    header("Location: login.php");
    exit;
}

// Check cart
if (empty($_SESSION["cart"])) {
    header("Location: cart.php");
    exit;
}

$error = "";

// Get customer information
$fullname = $_SESSION["full_name"] ?? "";
$email = $_SESSION["email"] ?? "";
$phone = "";
$address = "";
$city = "";
$notes = "";

// Get cart products from database
function getCheckoutProducts($pdo, $cart) {

    if (empty($cart)) {
        return [];
    }

    $ids = array_keys($cart);

    $placeholders = implode(",", array_fill(0, count($ids), "?"));

    $stmt = $pdo->prepare("
        SELECT id, name, price, image
        FROM products
        WHERE id IN ($placeholders)
    ");

    $stmt->execute($ids);

    return $stmt->fetchAll();
}

$products = getCheckoutProducts($pdo, $_SESSION["cart"]);

// Calculate subtotal
$subtotal = 0;

foreach ($products as $product) {

    $id = (int) $product["id"];
    $quantity = (int) ($_SESSION["cart"][$id] ?? 0);

    $subtotal += (float) $product["price"] * $quantity;
}

$delivery = $subtotal > 0 ? 30 : 0;
$total = $subtotal + $delivery;


// Handle order submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fullname = trim($_POST["fullname"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $city = trim($_POST["city"] ?? "");
    $notes = trim($_POST["notes"] ?? "");
    $payment = $_POST["payment"] ?? "";

    if (
        $fullname === "" ||
        $phone === "" ||
        $address === "" ||
        $city === ""
    ) {
        $error = "Please complete all required fields.";

    } elseif (!preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {

        $error = "Please enter a valid phone number.";

    } elseif ($payment !== "cash") {

        $error = "Please select a valid payment method.";

    } else {

        try {

            // Re-fetch products before creating order
            $products = getCheckoutProducts($pdo, $_SESSION["cart"]);

            if (empty($products)) {
                throw new Exception("Your cart is empty.");
            }

            // Recalculate total using database prices
            $subtotal = 0;

            foreach ($products as $product) {

                $id = (int) $product["id"];
                $quantity = (int) ($_SESSION["cart"][$id] ?? 0);

                if ($quantity < 1) {
                    throw new Exception("Invalid product quantity.");
                }

                $subtotal += (float) $product["price"] * $quantity;
            }

            $delivery = $subtotal > 0 ? 30 : 0;
            $total = $subtotal + $delivery;

            // Prepare delivery information
            $deliveryAddress = $address . ", " . $city;

            if ($notes !== "") {
                $deliveryAddress .= "\nOrder Notes: " . $notes;
            }

            // Start database transaction
            $pdo->beginTransaction();

            // Insert order
            $orderStmt = $pdo->prepare("
                INSERT INTO orders
                (
                    user_id,
                    total,
                    delivery_address,
                    phone,
                    payment_method
                )
                VALUES (?, ?, ?, ?, ?)
            ");

            $orderStmt->execute([
                $_SESSION["user_id"],
                $total,
                $deliveryAddress,
                $phone,
                "Cash on Delivery"
            ]);

            // Get new order ID
            $orderId = $pdo->lastInsertId();

            // Insert order items
            $itemStmt = $pdo->prepare("
                INSERT INTO order_items
                (
                    order_id,
                    product_id,
                    quantity,
                    price
                )
                VALUES (?, ?, ?, ?)
            ");

            foreach ($products as $product) {

                $productId = (int) $product["id"];
                $quantity = (int) $_SESSION["cart"][$productId];
                $price = (float) $product["price"];

                $itemStmt->execute([
                    $orderId,
                    $productId,
                    $quantity,
                    $price
                ]);
            }

            // Commit transaction
            $pdo->commit();

            // Clear cart
            $_SESSION["cart"] = [];

            // Redirect to customer orders
            header("Location: admin/customer/my-orders.php?placed=1");
            exit;

        } catch (Exception $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $error = "Unable to place your order. Please try again.";
        }
    }
}

// Recalculate totals for display
$subtotal = 0;

foreach ($products as $product) {

    $id = (int) $product["id"];
    $quantity = (int) ($_SESSION["cart"][$id] ?? 0);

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

    <title>Checkout | BITE&GO</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

</head>

<body>

<header class="navbar">

    <a href="index.php" class="logo">BITE&GO.</a>

    <nav class="nav-links">
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="login.php">Login</a>
        <a href="cart.php">My Cart</a>
    </nav>

    <a href="cart.php" class="cart-button">
        My Cart <span><?php echo array_sum($_SESSION["cart"]); ?></span>
    </a>

</header>


<main class="checkout-page">

    <section class="checkout-heading">

        <p>ALMOST THERE</p>

        <h1>CHECKOUT</h1>

        <span>Enter your delivery details to complete your order.</span>

    </section>


    <div class="checkout-layout">

        <section class="checkout-form-section">

            <h2>DELIVERY INFORMATION</h2>

            <?php if ($error !== ""): ?>

                <p class="error-message">
                    <?php echo htmlspecialchars($error); ?>
                </p>

            <?php endif; ?>


            <form action="checkout.php" method="POST" class="checkout-form">

                <div class="form-group">

                    <label for="fullname">Full Name</label>

                    <input
                        type="text"
                        id="fullname"
                        name="fullname"
                        placeholder="Enter your full name"
                        value="<?php echo htmlspecialchars($fullname); ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?php echo htmlspecialchars($email); ?>"
                        readonly
                    >

                </div>


                <div class="form-group">

                    <label for="phone">Phone Number</label>

                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        placeholder="Enter your phone number"
                        value="<?php echo htmlspecialchars($phone); ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="address">Delivery Address</label>

                    <input
                        type="text"
                        id="address"
                        name="address"
                        placeholder="Street, building, apartment"
                        value="<?php echo htmlspecialchars($address); ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="city">City</label>

                    <input
                        type="text"
                        id="city"
                        name="city"
                        placeholder="Enter your city"
                        value="<?php echo htmlspecialchars($city); ?>"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="notes">Order Notes (Optional)</label>

                    <textarea
                        id="notes"
                        name="notes"
                        placeholder="Any special instructions?"
                    ><?php echo htmlspecialchars($notes); ?></textarea>

                </div>


                <h2 class="payment-heading">PAYMENT METHOD</h2>


                <label class="payment-option">

                    <input
                        type="radio"
                        name="payment"
                        value="cash"
                        checked
                    >

                    <span>Cash on Delivery</span>

                </label>


                <button type="submit" class="checkout-submit">
                    PLACE ORDER
                </button>

            </form>

        </section>


        <aside class="checkout-summary">

            <h2>YOUR ORDER</h2>


            <?php foreach ($products as $product): ?>

                <?php
                    $id = (int) $product["id"];
                    $quantity = (int) $_SESSION["cart"][$id];
                    $name = htmlspecialchars($product["name"]);
                    $itemTotal = (float) $product["price"] * $quantity;
                ?>

                <div class="checkout-product">

                    <span>
                        <?php echo $name; ?> × <?php echo $quantity; ?>
                    </span>

                    <strong>
                        EGP <?php echo number_format($itemTotal, 2); ?>
                    </strong>

                </div>

            <?php endforeach; ?>


            <div class="checkout-price-row">

                <span>Subtotal</span>

                <span>
                    EGP <?php echo number_format($subtotal, 2); ?>
                </span>

            </div>


            <div class="checkout-price-row">

                <span>Delivery</span>

                <span>
                    EGP <?php echo number_format($delivery, 2); ?>
                </span>

            </div>


            <div class="checkout-final-total">

                <span>Total</span>

                <strong>
                    EGP <?php echo number_format($total, 2); ?>
                </strong>

            </div>


            <a href="cart.php" class="back-to-cart">
                ← Back to Cart
            </a>

        </aside>

    </div>

</main>


<footer class="footer">

    <p>© 2026 BITE&GO. All Rights Reserved.</p>

</footer>

</body>
</html>