
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Products | Smart Bazaaar</title>

    <link rel="stylesheet" href="public/css/style.css">
</head>

<body>

    <!-- Header -->

    <header class="site-header">

        <a class="brand" href="index.php">
            Smart Bazaaar
        </a>

        <button class="menu-toggle" id="menuToggle">
            ☰
        </button>

        <nav id="mainNav">

            <a href="login_mvc.php">Home</a>

            <?php if (isset($_SESSION["admin_logged_in"])) { ?>
                <a href="dashboard_mvc.php">Dashboard</a>
            <?php } ?>

            <a href="products_mvc.php">Products</a>

            <a href="cart_mvc.php">Cart</a>

            <?php if (isset($_SESSION["admin_logged_in"])) { ?>
                <a href="admin_mvc.php">Admin</a>
            <?php } ?>

        </nav>

    </header>


    <!-- Main Content -->

    <main class="page-container">

        <section class="page-heading">

            <span class="eyebrow">OUR COLLECTION</span>

            <h1>All Products</h1>

            <p>
                Explore our collection and find
                your favorite products.
            </p>

        </section>


        <!-- Search and Filter -->

        <section class="product-controls">

            <input
                type="text"
                id="searchInput"
                placeholder="Search products..."
            >

            <select id="categoryFilter">

                <option value="All">All Categories</option>
                <option value="Electronics">Electronics</option>
                <option value="Food">Food</option>
                <option value="Clothing">Clothing</option>
                <option value="Accessories">Accessories</option>
                <option value="Others">Others</option>

            </select>

        </section>


        <!-- Product Count -->

        <div class="product-result">

            <p>
                Showing <?php echo count($products); ?> Products
            </p>

        </div>


        <!-- Products -->

        <section class="section">

            <div class="product-grid" id="allProducts">

                <?php if (count($products) > 0) { ?>

                    <?php foreach ($products as $product) { ?>

                        <div class="product-card">

                            <?php if (!empty($product["image"])) { ?>

                                <img
                                    src="<?php echo htmlspecialchars($product["image"]); ?>"
                                    alt="<?php echo htmlspecialchars($product["name"]); ?>"
                                >

                            <?php } ?>

                            <h3>
                                <?php echo htmlspecialchars($product["name"]); ?>
                            </h3>

                            <p>
                                Category:
                                <?php echo htmlspecialchars($product["category"]); ?>
                            </p>

                            <p>
                                Price: ৳<?php echo htmlspecialchars($product["price"]); ?>
                            </p>

                            <form action="products_mvc.php" method="POST">

                                <input
                                    type="hidden"
                                    name="product_id"
                                    value="<?php echo (int)$product["id"]; ?>"
                                >

                                <button type="submit">
                                    Add to Cart
                                </button>

                            </form>

                        </div>

                    <?php } ?>

                <?php } else { ?>

                    <p class="no-products">
                        No products found.
                    </p>

                <?php } ?>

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

</body>

</html>
