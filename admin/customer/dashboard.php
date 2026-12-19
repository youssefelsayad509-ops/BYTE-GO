<?php
session_start();

if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "customer") {
    header("Location: ../../login.php");
    exit;
}

require_once '../../config/database.php';

// Get customer order statistics
$sql = "SELECT
            COUNT(*) AS total_orders,
            SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) AS pending_orders,
            SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) AS completed_orders
        FROM orders
        WHERE user_id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION["user_id"]]);

$stats = $stmt->fetch();

$total_orders = $stats["total_orders"] ?? 0;
$pending_orders = $stats["pending_orders"] ?? 0;
$completed_orders = $stats["completed_orders"] ?? 0;

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Dashboard | BITE&GO</title>

    <link rel="stylesheet" href="../../assets/css/style.css">

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

</head>

<body>

<header class="navbar">

    <div class="logo">
        BITE&GO. <span>CUSTOMER</span>
    </div>

    <nav>
        <a href="../../index.php">Home</a>
        <a href="../../menu.php">Menu</a>
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="my-orders.php">My Orders</a>
        <a href="../../logout.php">Logout</a>
    </nav>

</header>


<main class="admin-dashboard">

    <section class="admin-heading">

        <p>WELCOME TO BITE&GO</p>

        <h1>MY DASHBOARD</h1>

        <span>
            Welcome, <?= htmlspecialchars($_SESSION["full_name"]) ?>.
            Manage your account and track your orders.
        </span>

    </section>


    <section class="admin-stats">

        <div class="stat-card">

            <p>MY ORDERS</p>

            <h2><?= (int)$total_orders ?></h2>

        </div>


        <div class="stat-card">

            <p>PENDING ORDERS</p>

            <h2><?= (int)$pending_orders ?></h2>

        </div>


        <div class="stat-card">

            <p>COMPLETED ORDERS</p>

            <h2><?= (int)$completed_orders ?></h2>

        </div>

    </section>


    <section class="admin-actions">

        <h2>QUICK ACTIONS</h2>

        <div class="admin-action-buttons">

            <a href="../../menu.php" class="checkout-submit">
                ORDER NOW
            </a>

            <a href="my-orders.php" class="back-to-cart">
                VIEW MY ORDERS
            </a>

            <a href="../../cart.php" class="back-to-cart">
                MY CART
            </a>

        </div>

    </section>

</main>


<footer class="footer">

    <p>© 2026 BITE&GO. All Rights Reserved.</p>

</footer>

</body>
</html>