<?php
require_once 'auth.php';
require_once '../config/database.php';

$error = "";

$product_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$product_id) {
    header("Location: products.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: products.php?error=notfound");
    exit;
}

$categoryStmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $categoryStmt->fetchAll();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $category_id = filter_input(INPUT_POST, 'category', FILTER_VALIDATE_INT);
    $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
    $description = trim($_POST["description"] ?? "");

    if ($name === "" || !$category_id || !$price || $price <= 0) {
        $error = "Please enter valid product information.";
    } else {

        $checkCategory = $pdo->prepare(
            "SELECT id FROM categories WHERE id = ?"
        );
        $checkCategory->execute([$category_id]);

        if (!$checkCategory->fetch()) {
            $error = "Please select a valid category.";
        } else {

            $imagePath = $product["image"];

            if (
                isset($_FILES["image"]) &&
                $_FILES["image"]["error"] !== UPLOAD_ERR_NO_FILE
            ) {

                if ($_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
                    $error = "Image upload failed. Please try again.";
                } elseif ($_FILES["image"]["size"] > 5 * 1024 * 1024) {
                    $error = "Image size must not exceed 5 MB.";
                } else {

                    $allowedTypes = [
                        "image/jpeg" => "jpg",
                        "image/png" => "png",
                        "image/webp" => "webp"
                    ];

                    $finfo = new finfo(FILEINFO_MIME_TYPE);
                    $mimeType = $finfo->file($_FILES["image"]["tmp_name"]);

                    if (!isset($allowedTypes[$mimeType])) {
                        $error = "Only JPG, PNG, and WEBP images are allowed.";
                    } else {

                        $uploadDirectory = "../images/products/";

                        if (!is_dir($uploadDirectory)) {
                            mkdir($uploadDirectory, 0755, true);
                        }

                        $fileName = bin2hex(random_bytes(16)) . "." . $allowedTypes[$mimeType];
                        $destination = $uploadDirectory . $fileName;

                        if (move_uploaded_file(
                            $_FILES["image"]["tmp_name"],
                            $destination
                        )) {
                            $imagePath = "images/products/" . $fileName;
                        } else {
                            $error = "Could not save the uploaded image.";
                        }
                    }
                }
            }

            if ($error === "") {

                $updateStmt = $pdo->prepare("
                    UPDATE products
                    SET
                        category_id = ?,
                        name = ?,
                        description = ?,
                        price = ?,
                        image = ?
                    WHERE id = ?
                ");

                $updateStmt->execute([
                    $category_id,
                    $name,
                    $description,
                    $price,
                    $imagePath,
                    $product_id
                ]);

                header("Location: products.php?updated=1");
                exit;
            }
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && $error !== "") {
    $product["name"] = $_POST["name"] ?? $product["name"];
    $product["category_id"] = $_POST["category"] ?? $product["category_id"];
    $product["price"] = $_POST["price"] ?? $product["price"];
    $product["description"] = $_POST["description"] ?? $product["description"];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Product | BITE&GO</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        .edit-product-container {
            max-width: 750px;
            margin: 40px auto;
            padding: 35px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.07);
        }

        .edit-product-container h2 {
            margin-bottom: 25px;
            font-size: 24px;
        }

        .edit-product-container .form-group {
            margin-bottom: 20px;
        }

        .edit-product-container label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .edit-product-container input,
        .edit-product-container select,
        .edit-product-container textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-family: inherit;
            font-size: 14px;
        }

        .edit-product-container textarea {
            min-height: 110px;
            resize: vertical;
        }

        .current-image {
            margin: 15px 0 20px;
        }

        .current-image img {
            width: 150px;
            height: 130px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ddd;
            display: block;
            margin-top: 10px;
        }

        .edit-error {
            padding: 12px;
            margin-bottom: 20px;
            background: #ffecec;
            color: #b00020;
            border-radius: 6px;
        }

        .edit-product-container .checkout-submit {
            width: 100%;
            cursor: pointer;
            border: none;
        }

        .edit-back {
            display: inline-block;
            margin-top: 22px;
            text-decoration: none;
            color: #222;
            font-weight: 600;
        }

        @media (max-width: 600px) {
            .edit-product-container {
                margin: 20px 15px;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<header class="admin-navbar">
    <div class="admin-logo">BITE&GO. <span>ADMIN</span></div>

    <nav class="admin-nav">
        <a href="dashboard.php">Dashboard</a>
        <a href="products.php">Products</a>
        <a href="add-product.php">Add Product</a>
        <a href="orders.php">Orders</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<main class="admin-main">

    <section class="admin-heading">
        <p>PRODUCT MANAGEMENT</p>
        <h1>EDIT PRODUCT</h1>
        <span>Update your product information.</span>
    </section>

    <section class="edit-product-container">

        <h2>Edit Product Information</h2>

        <?php if ($error !== ""): ?>
            <div class="edit-error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="edit-product.php?id=<?= (int)$product_id ?>"
              method="POST"
              enctype="multipart/form-data">

            <div class="form-group">
                <label for="name">Product Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="<?= htmlspecialchars($product["name"]) ?>"
                    placeholder="Enter product name"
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
                            <?= $product["category_id"] == $category["id"] ? "selected" : "" ?>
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
                    value="<?= htmlspecialchars((string)$product["price"]) ?>"
                    placeholder="Enter price"
                    required
                >
            </div>

            <div class="form-group">
                <label for="description">Description</label>

                <textarea
                    id="description"
                    name="description"
                    placeholder="Enter product description"
                ><?= htmlspecialchars($product["description"] ?? "") ?></textarea>
            </div>

            <div class="current-image">
                <label>Current Product Image</label>

                <?php if (!empty($product["image"])): ?>
                    <img
                        src="../<?= htmlspecialchars($product["image"]) ?>"
                        alt="Current Product Image"
                    >
                <?php else: ?>
                    <p>No image available.</p>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="image">Change Product Image</label>

                <input
                    type="file"
                    id="image"
                    name="image"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <small>Leave empty to keep the current image. Maximum size: 5 MB.</small>
            </div>

            <button type="submit" class="checkout-submit">
                SAVE CHANGES
            </button>

        </form>

        <a href="products.php" class="edit-back">
            ← Back to Products
        </a>

    </section>

</main>

<footer class="admin-footer">
    <p>© 2026 BITE&GO. All Rights Reserved.</p>
</footer>

</body>
</html>