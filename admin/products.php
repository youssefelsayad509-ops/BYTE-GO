<?php

require_once 'auth.php';
require_once '../config/database.php';

$message = "";
$error = "";

// Delete product
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_product"])) {

    $product_id = filter_input(INPUT_POST, "product_id", FILTER_VALIDATE_INT);

    if ($product_id) {
        try {
            $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
            $stmt->execute([$product_id]);

            if ($stmt->rowCount() > 0) {
                $message = "Product deleted successfully.";
            } else {
                $error = "Product not found.";
            }

        } catch (PDOException $e) {
            $error = "This product cannot be deleted because it is used in an order.";
        }

    } else {
        $error = "Invalid product.";
    }
}

// Get all products
$stmt = $pdo->query("
    SELECT
        products.id,
        products.name,
        products.description,
        products.price,
        products.image,
        categories.name AS category_name
    FROM products
    LEFT JOIN categories
        ON products.category_id = categories.id
    ORDER BY products.id DESC
");

$products = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Products | BITE&GO</title>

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

        /* Navbar */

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

        /* Main */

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

        /* Products Card */

        .products-card {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 25px rgba(0,0,0,.04);
        }

        .products-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .products-header h2 {
            font-size: 19px;
            font-weight: 900;
            margin: 0;
        }

        .add-button {
            display: inline-block;
            background: #f47b20;
            color: #fff;
            padding: 14px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 800;
            transition: .3s;
        }

        .add-button:hover {
            background: #171717;
        }

        /* Messages */

        .message {
            padding: 14px 18px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 600;
        }

        .success {
            background: #e8f7ed;
            color: #217a3c;
        }

        .error {
            background: #fdeaea;
            color: #b42318;
        }

        /* Table */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .products-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        .products-table th {
            background: #171717;
            color: #fff;
            padding: 17px 15px;
            text-align: left;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .products-table td {
            padding: 16px 15px;
            border-bottom: 1px solid #eee;
            font-size: 12px;
            font-weight: 600;
            vertical-align: middle;
        }

        .products-table tr:hover td {
            background: #fafafa;
        }

        .product-image {
            width: 65px;
            height: 65px;
            object-fit: cover;
            border-radius: 5px;
            background: #eee;
        }

        .no-image {
            width: 65px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eee;
            color: #777;
            border-radius: 5px;
            font-size: 10px;
        }

        .product-name {
            font-weight: 800;
        }

        .product-price {
            font-weight: 800;
            white-space: nowrap;
        }

        /* Actions */

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .edit-button,
        .delete-button {
            border: none;
            padding: 10px 13px;
            border-radius: 4px;
            color: #fff;
            font-size: 10px;
            font-weight: 800;
            text-decoration: none;
            cursor: pointer;
            font-family: inherit;
        }

        .edit-button {
            background: #171717;
        }

        .edit-button:hover {
            background: #444;
        }

        .delete-button {
            background: #d93636;
        }

        .delete-button:hover {
            background: #a91f1f;
        }

        .empty-message {
            text-align: center;
            padding: 45px 15px !important;
            color: #888;
        }

        /* Footer */

        .admin-footer {
            background: #171717;
            color: #fff;
            text-align: center;
            padding: 25px;
            font-size: 12px;
            margin-top: 60px;
        }

        /* Responsive */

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

            .products-card {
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

        <a href="dashboard.php">Dashboard</a>

        <a href="products.php" class="active">Products</a>

        <a href="add-product.php">Add Product</a>

        <a href="orders.php">Orders</a>

        <a href="../logout.php">Logout</a>

    </nav>

</header>


<main class="admin-main">

    <section class="admin-heading">

        <p>PRODUCT MANAGEMENT</p>

        <h1>ALL PRODUCTS</h1>

        <span>Manage your BITE&GO restaurant menu.</span>

    </section>


    <section class="products-card">

        <div class="products-header">

            <h2>PRODUCT LIST (<?= count($products) ?>)</h2>

            <a href="add-product.php" class="add-button">
                + ADD PRODUCT
            </a>

        </div>


        <?php if ($message !== ""): ?>

            <div class="message success">
                <?= htmlspecialchars($message) ?>
            </div>

        <?php endif; ?>


        <?php if ($error !== ""): ?>

            <div class="message error">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>


        <div class="table-wrapper">

            <table class="products-table">

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>

                </thead>


                <tbody>

                    <?php if (count($products) > 0): ?>

                        <?php foreach ($products as $product): ?>

                            <tr>

                                <td>
                                    #<?= (int)$product["id"] ?>
                                </td>


                                <td>

                                    <?php if (!empty($product["image"])): ?>

                                        <img
                                            src="../<?= htmlspecialchars($product["image"]) ?>"
                                            alt="<?= htmlspecialchars($product["name"]) ?>"
                                            class="product-image"
                                        >

                                    <?php else: ?>

                                        <div class="no-image">
                                            NO IMAGE
                                        </div>

                                    <?php endif; ?>

                                </td>


                                <td class="product-name">
                                    <?= htmlspecialchars($product["name"]) ?>
                                </td>


                                <td>
                                    <?= htmlspecialchars($product["category_name"] ?? "Uncategorized") ?>
                                </td>


                                <td class="product-price">
                                    EGP <?= number_format((float)$product["price"], 2) ?>
                                </td>


                                <td>

                                    <div class="action-buttons">

                                        <a
                                            href="edit-product.php?id=<?= (int)$product["id"] ?>"
                                            class="edit-button"
                                        >
                                            EDIT
                                        </a>


                                        <form
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this product?');"
                                        >

                                            <input
                                                type="hidden"
                                                name="product_id"
                                                value="<?= (int)$product["id"] ?>"
                                            >

                                            <button
                                                type="submit"
                                                name="delete_product"
                                                class="delete-button"
                                            >
                                                DELETE
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="empty-message">
                                No products available yet.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>


<footer class="admin-footer">

    <p>© 2026 BITE&GO. All Rights Reserved.</p>

</footer>

</body>

</html>