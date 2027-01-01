
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Shopping Cart | Smart Bazaaar</title>

    <link rel="stylesheet" href="public/css/style.css">
</head>

<body>

<header>
    <h1>Shopping Management System</h1>

    <nav>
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

<main class="cart-container">

    <h2>My Shopping Cart</h2>

    <div class="cart-layout">

        <section class="cart-items-section">

            <div id="cartItems">

                <?php if (count($cart) > 0) { ?>

                    <?php foreach ($cart as $productId => $item) { ?>

                        <div class="cart-item">

                            <?php if (!empty($item["image"])) { ?>
                                <img
                                    src="<?php echo htmlspecialchars($item["image"]); ?>"
                                    alt="<?php echo htmlspecialchars($item["name"]); ?>"
                                    width="100">
                            <?php } ?>

                            <h3>
                                <?php echo htmlspecialchars($item["name"]); ?>
                            </h3>

                            <p>
                                Price: ৳<?php echo number_format($item["price"], 2); ?>
                            </p>

                            <form action="cart_mvc.php" method="POST">

                                <input type="hidden" name="productId"
                                    value="<?php echo (int)$productId; ?>">

                                <label>Quantity:</label>

                                <input
                                    type="number"
                                    name="quantity"
                                    value="<?php echo (int)$item["quantity"]; ?>"
                                    min="0">

                                <button type="submit" name="updateQuantity">
                                    Update
                                </button>

                            </form>

                            <p>
                                Subtotal:
                                ৳<?php echo number_format(
                                    $item["price"] * $item["quantity"], 2
                                ); ?>
                            </p>

                            <form action="cart_mvc.php" method="POST">

                                <button
                                    type="submit"
                                    name="removeProduct"
                                    value="<?php echo (int)$productId; ?>">
                                    Remove
                                </button>

                            </form>

                        </div>

                    <?php } ?>

                <?php } else { ?>

                    <p>Your cart is empty.</p>

                <?php } ?>

            </div>

            <?php if (count($cart) > 0) { ?>

                <form action="cart_mvc.php" method="POST">

                    <button type="submit" name="clearCart" class="clear-btn">
                        Clear Cart
                    </button>

                </form>

            <?php } ?>

        </section>

        <section class="cart-summary">

            <h3>Order Summary</h3>

            <div class="summary-row">
                <span>Total Items:</span>
                <span><?php echo $totalItems; ?></span>
            </div>

            <div class="summary-row">
                <span>Total Amount:</span>
                <span>৳<?php echo number_format($totalAmount, 2); ?></span>
            </div>

            <?php if (count($cart) > 0) { ?>

                <a href="receipt_mvc.php" class="checkout-btn">
                    Proceed to Checkout
                </a>

            <?php } else { ?>

                <button class="checkout-btn" disabled>
                    Proceed to Checkout
                </button>

            <?php } ?>

            <a href="products_mvc.php" class="continue-btn">
                Continue Shopping
            </a>

        </section>

    </div>

</main>

<footer>
    <p>© 2026 Shopping Management System</p>
</footer>

</body>
</html>
