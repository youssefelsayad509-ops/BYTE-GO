<?php
session_start();
require_once 'config/database.php';

$error = "";

// لو المستخدم مسجل دخول بالفعل، وجهه لصفحته
if (isset($_SESSION["user_id"], $_SESSION["role"])) {
    if ($_SESSION["role"] === "admin") {
        header("Location: admin/dashboard.php");
        exit;
    }
    if ($_SESSION["role"] === "customer") {
        header("Location: admin/customer/dashboard.php");
        exit;
    }
}

// معالجة فورم تسجيل الدخول
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $error = "Please enter your email and password.";
    } else {
        $stmt = $pdo->prepare("SELECT id, full_name, email, password, role FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user["password"])) {
            session_regenerate_id(true);
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["full_name"] = $user["full_name"];
            $_SESSION["email"] = $user["email"];
            $_SESSION["role"] = $user["role"];

            if ($user["role"] === "admin") {
                header("Location: admin/dashboard.php");
                exit;
            }
            header("Location: admin/customer/dashboard.php");
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BITE&GO | Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>
<header class="navbar">
    <a href="index.php" class="logo">BITE<span>&</span>GO<span class="logo-dot">.</span></a>
    <nav class="nav-links">
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="login.php" class="active">Login</a>
    </nav>
    <a href="cart.php" class="cart-button">My Cart <span>0</span></a>
</header>

<main>
    <section class="popular">
        <div class="section-heading">
            <div>
                <span class="small-label">WELCOME BACK</span>
                <h2>Login to Your Account</h2>
                <p>Enter your details to continue enjoying your favorite food.</p>
            </div>
        </div>

        <?php if ($error !== ""): ?>
            <div class="form-errors"><p><?= htmlspecialchars($error) ?></p></div>
        <?php endif; ?>

        <?php if (isset($_GET["registered"])): ?>
            <div class="form-success">Registration successful! Please login.</div>
        <?php endif; ?>

        <form action="login.php" method="POST" class="auth-form">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>

            <button type="submit" class="checkout-submit">LOGIN</button>

            <p class="auth-switch">
                Don't have an account? <a href="register.php">Register Now</a>
            </p>
        </form>
    </section>
</main>

<footer class="footer">
    <p>© 2026 BITE&GO. All Rights Reserved.</p>
</footer>
</body>
</html>