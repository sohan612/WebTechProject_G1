
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | Smart Bazaaar</title>

    <link rel="stylesheet" href="public/css/style.css">
</head>

<body>

    <!-- Header -->
    <header class="site-header">

        <a class="brand" href="index_mvc.html">Smart Bazaaar</a>

        <button class="menu-toggle" id="menuToggle">
            ☰
        </button>

        <nav id="mainNav">

            <a href="index_mvc.html">Home</a>

            <a class="active" href="dashboard_mvc.php">Dashboard</a>

            <a href="products_mvc.php">Products</a>

            <a href="cart_mvc.php">
                Cart
                <span class="cart-count" id="navCartCount">
                    <?php echo $totalCartItems; ?>
                </span>
            </a>

            <a href="admin_mvc.php">Admin</a>

        </nav>

    </header>


    <!-- Main Content -->
    <main class="page-container">

        <section class="page-heading">

            <span class="eyebrow">OVERVIEW</span>

            <h1>Dashboard</h1>

            <p>
                Welcome to your Smart Bazaaar dashboard.
                Manage and monitor your shopping activities.
            </p>

        </section>


        <!-- Statistics Cards -->
        <section class="stats-grid">

            <div class="stat-card">
                <span class="stat-icon">📦</span>
                <h3>Total Products</h3>
                <h2 id="totalProducts">
                    <?php echo $totalProducts; ?>
                </h2>
            </div>

            <div class="stat-card">
                <span class="stat-icon">🗂️</span>
                <h3>Total Categories</h3>
                <h2 id="totalCategories">
                    <?php echo $totalCategories; ?>
                </h2>
            </div>

            <div class="stat-card">
                <span class="stat-icon">🛒</span>
                <h3>Cart Items</h3>
                <h2 id="totalCartItems">
                    <?php echo $totalCartItems; ?>
                </h2>
            </div>

            <div class="stat-card">
                <span class="stat-icon">💰</span>
                <h3>Cart Value</h3>
                <h2 id="totalCartValue">
                    ৳<?php echo number_format($totalCartValue, 2); ?>
                </h2>
            </div>

            <div class="stat-card">
                <span class="stat-icon">💵</span>
                <h3>Total Sales</h3>
                <h2 id="totalSales">৳0.00</h2>
            </div>

            <div class="stat-card">
                <span class="stat-icon">🛍️</span>
                <h3>Sold Items</h3>
                <h2 id="totalSoldItems">0</h2>
            </div>

            <div class="stat-card">
                <span class="stat-icon">📊</span>
                <h3>Total Quantity</h3>
                <h2 id="totalQuantity">0</h2>
            </div>

        </section>


        <!-- Recent Products -->
        <section class="section">

            <div class="section-heading">

                <div>
                    <span class="eyebrow">LATEST COLLECTION</span>
                    <h2>Recent Products</h2>
                </div>

                <a href="products_mvc.php" class="text-link">
                    View Products →
                </a>

            </div>

            <div class="product-grid" id="recentProducts">

                <?php if (empty($recentProducts)) { ?>

                    <p>No Products Available!</p>

                <?php } else { ?>

                    <?php foreach ($recentProducts as $product) { ?>

                        <div class="product-card">

                            <div class="product-visual">

                                <?php if (!empty($product["image"])) { ?>

                                    <img
                                        src="<?php echo htmlspecialchars($product["image"]); ?>"
                                        alt="<?php echo htmlspecialchars($product["name"]); ?>"
                                    >

                                <?php } else { ?>

                                    <span>
                                        <?php echo htmlspecialchars($product["icon"] ?? "🛍️"); ?>
                                    </span>

                                <?php } ?>

                            </div>

                            <div class="product-info">

                                <p class="product-category">
                                    <?php echo htmlspecialchars($product["category"]); ?>
                                </p>

                                <h3>
                                    <?php echo htmlspecialchars($product["name"]); ?>
                                </h3>

                                <p class="product-description">
                                    <?php echo htmlspecialchars($product["description"] ?? ""); ?>
                                </p>

                                <div class="product-bottom">

                                    <h3 class="product-price">
                                        ৳<?php echo htmlspecialchars($product["price"]); ?>
                                    </h3>

                                    <form action="products_mvc.php" method="POST">

                                        <input
                                            type="hidden"
                                            name="product_id"
                                            value="<?php echo $product["id"]; ?>"
                                        >

                                        <button type="submit" class="add-cart-btn">
                                            Add to Cart
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    <?php } ?>

                <?php } ?>

            </div>

        </section>


        <!-- Quick Actions -->
        <section class="quick-actions">

            <h2>Quick Actions</h2>

            <div class="action-grid">

                <a href="products_mvc.php" class="action-card">
                    <span>🛍️</span>
                    <h3>Browse Products</h3>
                    <p>Explore available products.</p>
                </a>

                <a href="cart_mvc.php" class="action-card">
                    <span>🛒</span>
                    <h3>View Cart</h3>
                    <p>Check your selected products.</p>
                </a>

                <a href="admin_mvc.php" class="action-card">
                    <span>⚙️</span>
                    <h3>Admin Panel</h3>
                    <p>Manage products and inventory.</p>
                </a>

            </div>

        </section>

    </main>


    <!-- Footer -->
    <footer>

        <p>
            © 2026 Smart Bazaaar · Shopping Management System
        </p>

        <p>
            email : work.sohanur@gmail.com
        </p>

    </footer>

    <script src="public/js/common.js"></script>

</body>
</html>
