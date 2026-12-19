<?php
require_once 'auth.php';
require_once '../config/database.php';

$message = "";
$error = "";

$allowed_statuses = [
    "Pending",
    "Processing",
    "Shipped",
    "Completed",
    "Cancelled"
];

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_status"])) {

    $order_id = (int)($_POST["order_id"] ?? 0);
    $status = $_POST["status"] ?? "";

    if ($order_id <= 0 || !in_array($status, $allowed_statuses, true)) {

        $error = "Invalid order information.";

    } else {

        $check = $pdo->prepare("SELECT id, status FROM orders WHERE id = ?");
        $check->execute([$order_id]);
        $existing_order = $check->fetch();

        if (!$existing_order) {

            $error = "Order not found.";

        } elseif ($existing_order["status"] === $status) {

            $message = "Order status is already up to date.";

        } else {

            $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmt->execute([$status, $order_id]);

            if ($stmt->rowCount() > 0) {
                $message = "Order status updated successfully.";
            } else {
                $error = "Failed to update order status.";
            }
        }
    }
}

$sql = "SELECT
            orders.id,
            orders.created_at,
            orders.total,
            orders.payment_method,
            orders.status,
            users.full_name,
            users.email
        FROM orders
        INNER JOIN users ON orders.user_id = users.id
        ORDER BY orders.created_at DESC";

$stmt = $pdo->query($sql);
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Orders | BITE&GO Admin</title>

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
            margin: 0;
        }

        .admin-heading h1 {
            font-size: 42px;
            font-weight: 900;
            margin: 10px 0;
        }

        .admin-heading span {
            color: #777;
            font-size: 14px;
        }

        .orders-card {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0,0,0,.04);
        }

        .orders-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .orders-card-header h2 {
            font-size: 19px;
            font-weight: 900;
            margin: 0;
        }

        .orders-count {
            background: #fff0e5;
            color: #f47b20;
            padding: 9px 15px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 800;
        }

        .orders-message {
            padding: 14px;
            margin-bottom: 20px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 700;
        }

        .orders-success {
            background: #e8f8ed;
            color: #207a3c;
        }

        .orders-error {
            background: #fdeaea;
            color: #b42318;
        }

        .orders-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .orders-table {
            width: 100%;
            min-width: 950px;
            border-collapse: collapse;
            text-align: left;
        }

        .orders-table thead {
            background: #171717;
            color: #fff;
        }

        .orders-table th {
            padding: 17px 14px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .7px;
            white-space: nowrap;
        }

        .orders-table td {
            padding: 17px 14px;
            font-size: 12px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        .orders-table tbody tr:hover {
            background: #fafafa;
        }

        .order-id {
            color: #f47b20;
            font-weight: 900;
        }

        .customer-name {
            font-weight: 800;
            margin-bottom: 5px;
        }

        .customer-email {
            color: #777;
            font-size: 11px;
        }

        .order-total {
            font-weight: 900;
            white-space: nowrap;
        }

        .order-status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-processing {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-shipped {
            background: #e0e7ff;
            color: #4338ca;
        }

        .status-completed {
            background: #d1fae5;
            color: #065f46;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-form {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .status-select {
            padding: 9px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
            font-size: 11px;
            background: #fff;
        }

        .status-button {
            padding: 10px 13px;
            background: #f47b20;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-family: inherit;
            font-size: 11px;
            font-weight: 800;
        }

        .status-button:hover {
            background: #171717;
        }

        .no-orders {
            text-align: center;
            padding: 50px 20px !important;
            color: #777;
        }

        .admin-footer {
            background: #171717;
            color: #fff;
            text-align: center;
            padding: 25px;
            font-size: 12px;
            margin-top: 60px;
        }

        @media(max-width: 768px) {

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

            .orders-card {
                padding: 18px;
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

        <a href="dashboard.php">Dashboard</a>

        <a href="products.php">Products</a>

        <a href="add-product.php">Add Product</a>

        <a href="orders.php" class="active">Orders</a>

        <a href="../logout.php">Logout</a>

    </nav>

</header>

<main class="admin-main">

    <section class="admin-heading">
        <p>ORDER MANAGEMENT</p>
        <h1>Customer Orders</h1>
        <span>Review incoming orders and update their fulfillment status.</span>
    </section>

    <div class="orders-card">

        <div class="orders-card-header">
            <h2>All Orders</h2>
            <span class="orders-count"><?php echo count($orders); ?> Orders</span>
        </div>

        <?php if ($message !== ""): ?>
            <div class="orders-message orders-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <?php if ($error !== ""): ?>
            <div class="orders-message orders-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="orders-table-wrapper">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Payment Method</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Update Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="7" class="no-orders">No orders found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($orders as $order): ?>
                            <?php
                                $status_class = 'status-' . strtolower(preg_replace('/[^a-zA-Z0-9_-]/', '', $order['status']));
                            ?>
                            <tr>
                                <td class="order-id">#<?php echo (int)$order['id']; ?></td>
                                <td>
                                    <div class="customer-name"><?php echo htmlspecialchars($order['full_name']); ?></div>
                                    <div class="customer-email"><?php echo htmlspecialchars($order['email']); ?></div>
                                </td>
                                <td><?php echo htmlspecialchars($order['created_at']); ?></td>
                                <td><?php echo htmlspecialchars($order['payment_method']); ?></td>
                                <td class="order-total"><?php echo number_format((float)$order['total'], 2); ?></td>
                                <td>
                                    <span class="order-status <?php echo htmlspecialchars($status_class); ?>">
                                        <?php echo htmlspecialchars($order['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" class="status-form">
                                        <input type="hidden" name="order_id" value="<?php echo (int)$order['id']; ?>">
                                        <select name="status" class="status-select">
                                            <?php foreach ($allowed_statuses as $st): ?>
                                                <option value="<?php echo htmlspecialchars($st); ?>" <?php echo ($order['status'] === $st) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($st); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" name="update_status" class="status-button">UPDATE</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

</main>

<footer class="admin-footer">
    BITE&GO. All rights reserved.
</footer>

</body>

</html>