<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BITE&GO | Fresh Food, Fast Delivery</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>

<header class="navbar">
    <a href="index.php" class="logo">BITE<span>&</span>GO<span class="logo-dot">.</span></a>

    <nav class="nav-links">
        <a href="index.php" class="active">Home</a>
        <a href="menu.php">Menu</a>
        <a href="login.php">Login</a>
    </nav>

    <a href="cart.php" class="cart-button">My Cart <span>0</span></a>
</header>

<main>

    <section class="hero">
        <div class="hero-content">
            <span class="hero-label">FRESH FOOD. GOOD MOOD.</span>

            <h1>GOOD FOOD.<br>GOOD <span>MOOD.</span></h1>

            <p>
                Delicious food made fresh, served fast.
                Your favorite meals are just one click away.
            </p>

            <a href="menu.php" class="primary-button">ORDER NOW <span>→</span></a>
        </div>

        <div class="hero-image">
            <img src="images/pizza/cheese-pizza.jpeg" alt="Delicious Cheese Pizza">
            <div class="image-tag">FRESH & DELICIOUS</div>
        </div>
    </section>

    <section class="categories">
        <div class="section-heading">
            <div>
                <span class="small-label">EXPLORE OUR MENU</span>
                <h2>What are you craving?</h2>
            </div>
            <a href="menu.php" class="view-all">View All →</a>
        </div>

        <div class="category-grid">
            <a href="menu.php?category=pizza" class="category-card">
                <div class="category-icon">🍕</div>
                <h3>Pizza</h3>
                <span>Fresh & Cheesy</span>
            </a>

            <a href="menu.php?category=burgers" class="category-card">
                <div class="category-icon">🍔</div>
                <h3>Burgers</h3>
                <span>Juicy & Delicious</span>
            </a>

            <a href="menu.php?category=drinks" class="category-card">
                <div class="category-icon">🥤</div>
                <h3>Drinks</h3>
                <span>Cold & Refreshing</span>
            </a>
        </div>
    </section>

    <section class="popular">
        <div class="section-heading">
            <div>
                <span class="small-label">CUSTOMER FAVORITES</span>
                <h2>Popular Right Now</h2>
            </div>
            <a href="menu.php" class="view-all">Full Menu →</a>
        </div>

        <div class="food-grid">
            <div class="food-card">
                <img src="images/pizza/cheese-pizza.jpeg" alt="Cheese Pizza">
                <div class="food-info">
                    <span class="food-category">PIZZA</span>
                    <h3>Classic Cheese Pizza</h3>
                    <div class="food-bottom">
                        <span class="price">EGP 150</span>
                        <a href="menu.php" class="add-button">+</a>
                    </div>
                </div>
            </div>

            <div class="food-card">
                <img src="images/pizza/shrimp-pizza.png" alt="Shrimp Pizza">
                <div class="food-info">
                    <span class="food-category">PIZZA</span>
                    <h3>Shrimp Pizza</h3>
                    <div class="food-bottom">
                        <span class="price">EGP 190</span>
                        <a href="menu.php" class="add-button">+</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<footer class="footer">
    <a href="index.php" class="logo">BITE<span>&</span>GO<span class="logo-dot">.</span></a>
    <p>Good Food. Good Mood. That's BITE&GO.</p>
    <span>© 2026 BITE&GO. All Rights Reserved.</span>
</footer>
<section style="text-align:center; padding:30px; background:#111; color:white;">
    <h2>Welcome to Our Project</h2>
    <p>Improved by a new contributor 🚀</p>
    <p>Thanks for visiting!</p>
</section>

    
</body>
</html>
