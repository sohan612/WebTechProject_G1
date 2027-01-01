
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Panel</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>Shopping Management System</h1>

        <nav>
            <a href="index_mvc.html">Home</a>
            <a href="dashboard_mvc.php">Dashboard</a>
            <a href="products_mvc.php">Products</a>
            <a href="cart_mvc.php">Cart</a>
            <a href="admin_mvc.php">Admin</a>
        </nav>
    </header>

    <main class="admin-container">

        <h2>Admin Panel</h2>

        <?php if (!empty($productError)) { ?>
            <p><?php echo htmlspecialchars($productError); ?></p>
        <?php } ?>

        <p>Manage your shopping products here.</p>

        <section class="admin-form">

            <h3>Add New Product</h3>

            <form id="productForm" method="POST">

                <label for="productName">Product Name</label>
                <input type="text"
                    id="productName"
                    name="productName"
                    placeholder="Enter product name"
                    required>

                <label for="productPrice">Product Price</label>
                <input type="number"
                    id="productPrice"
                    name="productPrice"
                    placeholder="Enter product price"
                    min="0.01"
                    step="0.01"
                    required>

                <label for="productCategory">Product Category</label>
                <select id="productCategory"
                    name="productCategory"
                    required>

                    <option value="">Select Category</option>
                    <option value="Electronics">Electronics</option>
                    <option value="Clothing">Clothing</option>
                    <option value="Food">Food</option>
                    <option value="Accessories">Accessories</option>
                    <option value="Others">Others</option>

                </select>

                <label for="productImage">Product Image URL</label>
                <input type="text"
                    id="productImage"
                    name="productImage"
                    placeholder="Enter image path (e.g. images/faceMask.jpg)">

                <button type="submit" class="add-product-btn">
                    Add Product
                </button>

            </form>

        </section>

        <div class="admin-product-grid">

            <?php foreach ($products as $product) { ?>

                <div class="admin-product-card">

                    <?php if (!empty($product["image"])) { ?>
                        <img src="<?php echo htmlspecialchars($product["image"]); ?>"
                             alt="<?php echo htmlspecialchars($product["name"]); ?>">
                    <?php } ?>

                    <h4><?php echo htmlspecialchars($product["name"]); ?></h4>

                    <p>Price: ৳<?php echo htmlspecialchars($product["price"]); ?></p>

                    <p>Category: <?php echo htmlspecialchars($product["category"]); ?></p>

                </div>

            <?php } ?>

        </div>

    </main>

    <footer>
        <p>© 2026 Shopping Management System</p>
    </footer>

</body>
</html>
