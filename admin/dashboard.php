<?php

require_once 'auth.php';
require_once '../config/database.php';

$stmt = $pdo->query("SELECT COUNT(*) FROM products");
$total_products = (int)$stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM orders");
$total_orders = (int)$stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'Pending'");
$new_orders = (int)$stmt->fetchColumn();

$stmt = $pdo->query("
    SELECT COALESCE(SUM(total), 0)
    FROM orders
    WHERE status = 'Completed'
");
$total_sales = (float)$stmt->fetchColumn();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | BITE&GO</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f7f7f7;
            color: #171717;
            font-family: 'Montserrat', sans-serif;
        }

        .admin-navbar {
            width: 100%;
            min-height: 80px;
            padding: 18px 6%;
            background: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
            border-bottom: 1px solid #eee;
            flex-wrap: wrap;
        }

        .admin-logo {
            font-size: 25px;
            font-weight: 900;
            color: #111;
            text-decoration: none;
            white-space: nowrap;
        }

        .admin-logo span {
            color: #f47b20;
        }

        .admin-nav {
            display: flex;
            align-items: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        .admin-nav a {
            text-decoration: none;
            color: #333;
            font-size: 13px;
            font-weight: 700;
            transition: .3s;
        }

        .admin-nav a:hover,
        .admin-nav a.active {
            color: #f47b20;
        }

        .admin-main {
            width: 88%;
            max-width: 1300px;
            margin: 55px auto;
            min-height: 550px;
        }

        .admin-heading {
            margin-bottom: 35px;
        }

        .admin-heading p {
            color: #f47b20;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 3px;
            margin-bottom: 10px;
        }

        .admin-heading h1 {
            font-size: 42px;
            font-weight: 900;
            margin: 0 0 12px;
        }

        .admin-heading span {
            color: #777;
            font-size: 14px;
        }

        .admin-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 45px;
        }

        .admin-stat-card {
            background: #fff;
            padding: 28px;
            border-radius: 10px;
            box-shadow: 0 5px 25px rgba(0,0,0,.04);
            border-bottom: 3px solid #f47b20;
        }

        .admin-stat-card p {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            color: #777;
            margin: 0 0 15px;
        }

        .admin-stat-card h2 {
            font-size: 34px;
            font-weight: 900;
            margin: 0;
            color: #171717;
        }

        .admin-stat-card small {
            display: block;
            margin-top: 10px;
            color: #999;
            font-size: 11px;
        }

        .admin-actions {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 25px rgba(0,0,0,.04);
        }

        .admin-actions h2 {
            font-size: 19px;
            font-weight: 900;
            margin: 0 0 25px;
        }

        .admin-action-links {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .admin-action-links a {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 55px;
            padding: 15px;
            background: #171717;
            color: #fff;
            text-decoration: none;
            text-align: center;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .5px;
            border-radius: 5px;
            transition: .3s;
        }

        .admin-action-links a:hover {
            background: #f47b20;
            transform: translateY(-3px);
        }

        .admin-action-links a.primary-action {
            background: #f47b20;
        }

        .admin-action-links a.primary-action:hover {
            background: #171717;
        }

        .admin-footer {
            background: #171717;
            color: #fff;
            text-align: center;
            padding: 25px;
            font-size: 12px;
            margin-top: 60px;
        }

        @media (max-width: 1000px) {

            .admin-stats {
                grid-template-columns: repeat(2, 1fr);
            }

        }

        @media (max-width: 768px) {

            .admin-navbar {
                flex-direction: column;
                justify-content: center;
            }

            .admin-nav {
                justify-content: center;
                gap: 15px;
            }

            .admin-main {
                width: 94%;
                margin: 35px auto;
            }

            .admin-heading h1 {
                font-size: 32px;
            }

            .admin-action-links {
                grid-template-columns: 1fr;
            }

        }

        @media (max-width: 480px) {

            .admin-stats {
                grid-template-columns: 1fr;
            }

            .admin-stat-card {
                padding: 22px;
            }

            .admin-actions {
                padding: 20px;
            }

        }

    </style>

</head>

<body>

<header class="admin-navbar">

    <a href="dashboard.php" class="admin-logo">
        BITE<span>&</span>GO. ADMIN
    </a>

    <nav class="admin-nav">

        <a href="dashboard.php" class="active">Dashboard</a>

        <a href="products.php">Products</a>

        <a href="add-product.php">Add Product</a>

        <a href="orders.php">Orders</a>

        <a href="../logout.php">Logout</a>

    </nav>

</header>


<main class="admin-main">

    <section class="admin-heading">

        <p>ADMINISTRATION</p>

        <h1>DASHBOARD</h1>

        <span>
            Welcome, <?= htmlspecialchars($_SESSION["full_name"]) ?>.
            Manage your BITE&GO restaurant.
        </span>

    </section>


    <section class="admin-stats">

        <div class="admin-stat-card">

            <p>TOTAL PRODUCTS</p>

            <h2><?= $total_products ?></h2>

            <small>Products available in your menu</small>

        </div>


        <div class="admin-stat-card">

            <p>TOTAL ORDERS</p>

            <h2><?= $total_orders ?></h2>

            <small>All customer orders</small>

        </div>


        <div class="admin-stat-card">

            <p>NEW ORDERS</p>

            <h2><?= $new_orders ?></h2>

            <small>Orders waiting for processing</small>

        </div>


        <div class="admin-stat-card">

            <p>COMPLETED SALES</p>

            <h2><?= number_format($total_sales, 0) ?></h2>

            <small>EGP from completed orders</small>

        </div>

    </section>


    <section class="admin-actions">

        <h2>QUICK ACTIONS</h2>

        <div class="admin-action-links">

            <a href="products.php">
                MANAGE PRODUCTS
            </a>

            <a href="add-product.php" class="primary-action">
                ADD NEW PRODUCT
            </a>

            <a href="orders.php">
                VIEW ORDERS
            </a>

        </div>

    </section>

</main>


<footer class="admin-footer">

    <p>© 2026 BITE&GO. All Rights Reserved.</p>

</footer>

</body>

</html>