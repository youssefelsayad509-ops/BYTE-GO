<?php

require_once 'auth.php';
require_once '../config/database.php';

$error = "";

$stmt = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC");
$categories = $stmt->fetchAll();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $category_id = filter_input(INPUT_POST, "category", FILTER_VALIDATE_INT);
    $price = filter_input(INPUT_POST, "price", FILTER_VALIDATE_FLOAT);
    $description = trim($_POST["description"] ?? "");

    $image_name = "";

    if ($name === "" || !$category_id || !$price || $price <= 0) {

        $error = "Please enter valid product information.";

    } elseif ($description === "") {

        $error = "Please enter a product description.";

    } elseif (!isset($_FILES["image"]) || $_FILES["image"]["error"] !== UPLOAD_ERR_OK) {

        $error = "Please select a valid product image.";

    } else {

        $stmt = $pdo->prepare("SELECT id FROM categories WHERE id = ?");
        $stmt->execute([$category_id]);

        if (!$stmt->fetch()) {

            $error = "Selected category does not exist.";

        } else {

            $allowed_types = [
                "image/jpeg" => "jpg",
                "image/png" => "png",
                "image/webp" => "webp"
            ];

            $file = $_FILES["image"];

            if ($file["size"] > 5 * 1024 * 1024) {

                $error = "Image size must not exceed 5 MB.";

            } else {

                $file_info = new finfo(FILEINFO_MIME_TYPE);
                $mime_type = $file_info->file($file["tmp_name"]);

                if (!isset($allowed_types[$mime_type])) {

                    $error = "Only JPG, PNG, and WEBP images are allowed.";

                } else {

                    $upload_directory = "../images/products/";

                    if (!is_dir($upload_directory)) {
                        mkdir($upload_directory, 0755, true);
                    }

                    $image_name = bin2hex(random_bytes(16)) . "." . $allowed_types[$mime_type];

                    $image_path = $upload_directory . $image_name;

                    if (!move_uploaded_file($file["tmp_name"], $image_path)) {

                        $error = "Failed to upload product image.";

                    } else {

                        try {

                            $image_database_path = "images/products/" . $image_name;

                            $stmt = $pdo->prepare("
                                INSERT INTO products
                                (category_id, name, description, price, image)
                                VALUES (?, ?, ?, ?, ?)
                            ");

                            $stmt->execute([
                                $category_id,
                                $name,
                                $description,
                                $price,
                                $image_database_path
                            ]);

                            header("Location: products.php?added=1");
                            exit;

                        } catch (PDOException $e) {

                            if (file_exists($image_path)) {
                                unlink($image_path);
                            }

                            $error = "Could not add the product. Please try again.";

                        }

                    }

                }

            }

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Product | BITE&GO</title>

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
            max-width: 1000px;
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

        .form-card {
            background: #fff;
            padding: 35px;
            border-radius: 10px;
            box-shadow: 0 5px 25px rgba(0,0,0,.04);
        }

        .form-card h2 {
            font-size: 19px;
            font-weight: 900;
            margin: 0 0 30px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            background: #fff;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #f47b20;
        }

        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }

        .form-group input[type="file"] {
            background: #fafafa;
        }

        .form-help {
            display: block;
            color: #888;
            font-size: 11px;
            margin-top: 8px;
        }

        .message {
            padding: 14px 18px;
            margin-bottom: 22px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 600;
        }

        .error {
            background: #fdeaea;
            color: #b42318;
        }

        .submit-button {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 5px;
            background: #f47b20;
            color: #fff;
            font-family: inherit;
            font-size: 12px;
            font-weight: 900;
            cursor: pointer;
            transition: .3s;
        }

        .submit-button:hover {
            background: #171717;
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: #171717;
            text-decoration: none;
            font-size: 12px;
            font-weight: 800;
        }

        .back-link:hover {
            color: #f47b20;
        }

        .admin-footer {
            background: #171717;
            color: #fff;
            text-align: center;
            padding: 25px;
            font-size: 12px;
            margin-top: 60px;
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

            .form-card {
                padding: 22px;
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

        <a href="add-product.php" class="active">Add Product</a>

        <a href="orders.php">Orders</a>

        <a href="../logout.php">Logout</a>

    </nav>

</header>


<main class="admin-main">

    <section class="admin-heading">

        <p>PRODUCT MANAGEMENT</p>

        <h1>ADD NEW PRODUCT</h1>

        <span>Add a new item to your restaurant menu.</span>

    </section>


    <section class="form-card">

        <h2>PRODUCT INFORMATION</h2>


        <?php if ($error !== ""): ?>

            <div class="message error">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php endif; ?>


        <form method="POST" enctype="multipart/form-data">

            <div class="form-group">

                <label for="name">Product Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter product name"
                    value="<?= htmlspecialchars($_POST["name"] ?? "") ?>"
                    maxlength="150"
                    required
                >

            </div>


            <div class="form-group">

                <label for="category">Category</label>

                <select id="category" name="category" required>

                    <option value="">Select Category</option>

                    <?php foreach ($categories as $category): ?>

                        <option
                            value="<?= (int)$category["id"] ?>"
                            <?= (($_POST["category"] ?? "") == $category["id"]) ? "selected" : "" ?>
                        >
                            <?= htmlspecialchars($category["name"]) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <div class="form-group">

                <label for="price">Price (EGP)</label>

                <input
                    type="number"
                    id="price"
                    name="price"
                    min="0.01"
                    step="0.01"
                    placeholder="Enter price"
                    value="<?= htmlspecialchars($_POST["price"] ?? "") ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label for="description">Description</label>

                <textarea
                    id="description"
                    name="description"
                    placeholder="Describe the product"
                    required
                ><?= htmlspecialchars($_POST["description"] ?? "") ?></textarea>

            </div>


            <div class="form-group">

                <label for="image">Product Image</label>

                <input
                    type="file"
                    id="image"
                    name="image"
                    accept=".jpg,.jpeg,.png,.webp"
                    required
                >

                <small class="form-help">
                    JPG, PNG, or WEBP. Maximum size: 5 MB.
                </small>

            </div>


            <button type="submit" class="submit-button">
                ADD PRODUCT
            </button>

        </form>


        <a href="products.php" class="back-link">
            ← Back to Products
        </a>

    </section>

</main>


<footer class="admin-footer">

    <p>© 2026 BITE&GO. All Rights Reserved.</p>

</footer>

</body>

</html>