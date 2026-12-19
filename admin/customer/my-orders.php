<?php
session_start();

require_once '../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$placed = isset($_GET['placed']) && $_GET['placed'] == '1';

$stmt = $pdo->prepare("SELECT id, created_at, payment_method, total, status FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders | BITE&GO</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f7f7f7; color: #171717; font-family: 'Montserrat', sans-serif; }
        .admin-navbar { width: 100%; min-height: 80px; padding: 18px 6%; background: #fff; display: flex; justify-content: space-between; align-items: center; gap: 25px; border-bottom: 1px solid #eee; flex-wrap: wrap; }
        .admin-logo { font-size: 25px; font-weight: 900; color: #111; text-decoration: none; }
        .admin-logo span { color: #f47b20; }
        .admin-nav { display: flex; align-items: center; gap: 25px; flex-wrap: wrap; }
        .admin-nav a { text-decoration: none; color: #333; font-size: 13px; font-weight: 700; transition: .3s; }
        .admin-nav a:hover, .admin-nav a.active { color: #f47b20; }
        .admin-main { width: 88%; max-width: 1300px; margin: 55px auto; min-height: 550px; }
        .admin-heading { margin-bottom: 35px; }
        .admin-heading p { color: #f47b20; font-size: 12px; font-weight: 800; letter-spacing: 3px; margin: 0; }
        .admin-heading h1 { font-size: 42px; font-weight: 900; margin: 10px 0; }
        .admin-heading span { color: #777; font-size: 14px; }
        .orders-card { background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 5px 25px rgba(0,0,0,.04); }
        .orders-card-header { display: flex; justify-content: space-between; align-items: center; gap: 15px; margin-bottom: 25px; flex-wrap: wrap; }
        .orders-card-header h2 { font-size: 19px; font-weight: 900; margin: 0; }
        .orders-count { background: #fff0e5; color: #f47b20; padding: 9px 15px; border-radius: 30px; font-size: 12px; font-weight: 800; }
        .orders-message { padding: 14px; margin-bottom: 20px; border-radius: 7px; font-size: 13px; font-weight: 700; }
        .orders-success { background: #e8f8ed; color: #207a3c; }
        .orders-table-wrapper { width: 100%; overflow-x: auto; }
        .orders-table { width: 100%; min-width: 750px; border-collapse: collapse; text-align: left; }
        .orders-table thead { background: #171717; color: #fff; }
        .orders-table th { padding: 17px 14px; font-size: 11px; font-weight: 800; letter-spacing: .7px; white-space: nowrap; }
        .orders-table td { padding: 17px 14px; font-size: 12px; border-bottom: 1px solid #eee; vertical-align: middle; }
        .orders-table tbody tr:hover { background: #fafafa; }
        .order-id { color: #f47b20; font-weight: 900; }
        .order-total { font-weight: 900; white-space: nowrap; }
        .order-status { display: inline-block; padding: 7px 11px; border-radius: 30px; font-size: 10px; font-weight: 800; white-space: nowrap; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-processing { background: #dbeafe; color: #1e40af; }
        .status-shipped { background: #e0e7ff; color: #4338ca; }
        .status-completed { background: #d1fae5; color: #065f46; }
        .status-cancelled { background: #fee2e2; color: #991b1b; }
        .no-orders { text-align: center; padding: 50px 20px !important; color: #777; }
        .admin-footer { background: #171717; color: #fff; text-align: center; padding: 25px; font-size: 12px; margin-top: 60px; }
        @media(max-width: 768px) {
            .admin-navbar { flex-direction: column; justify-content: center; }
            .admin-nav { justify-content: center; gap: 15px; }
            .admin-main { width: 94%; margin: 35px auto; }
            .admin-heading h1 { font-size: 32px; }
            .orders-card { padding: 18px; }
        }
    </style>
</head>
<body>
<header class="admin-navbar">
    <a href="../../index.php" class="admin-logo">BITE<span>&</span>GO.</a>
    <nav class="admin-nav">
        <a href="../../index.php">Home</a>
        <a href="../../menu.php">Menu</a>
        <a href="../../cart.php">Cart</a>
        <a href="my-orders.php" class="active">My Orders</a>
        <a href="../../logout.php">Logout</a>
    </nav>
</header>
<main class="admin-main">
    <section class="admin-heading">
        <p>CUSTOMER ORDERS</p>
        <h1>My Orders</h1>
        <span>Track your order history and current status.</span>
    </section>
    <div class="orders-card">
        <div class="orders-card-header">
            <h2>Order History</h2>
            <span class="orders-count"><?php echo count($orders); ?> Orders</span>
        </div>
        <?php if ($placed): ?>
            <div class="orders-message orders-success">Order placed successfully.</div>
        <?php endif; ?>
        <div class="orders-table-wrapper">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Payment Method</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="5" class="no-orders">No orders found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($orders as $order): ?>
                            <?php $status_class = 'status-' . strtolower(preg_replace('/[^a-zA-Z0-9_-]/', '', $order['status'])); ?>
                            <tr>
                                <td class="order-id">#<?php echo (int)$order['id']; ?></td>
                                <td><?php echo htmlspecialchars($order['created_at']); ?></td>
                                <td><?php echo htmlspecialchars($order['payment_method']); ?></td>
                                <td class="order-total"><?php echo number_format((float)$order['total'], 2); ?></td>
                                <td><span class="order-status <?php echo htmlspecialchars($status_class); ?>"><?php echo htmlspecialchars($order['status']); ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<footer class="admin-footer">BITE&GO. All rights reserved.</footer>
</body>
</html>