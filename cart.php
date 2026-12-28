
<?php

session_start();

if (
    !isset($_SESSION["admin_logged_in"]) &&
    !isset($_SESSION["customer_logged_in"])
) {
    header("Location: login.php");
    exit();
}

// Get Cart Items
$cart = $_SESSION["cart"] ?? [];

// Handle Cart 
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Clear Cart
    if (isset($_POST["clearCart"])) {
        $_SESSION["cart"] = [];
        header("Location: cart.php");
        exit();
    }

    // Remove Product
    if (isset($_POST["removeProduct"])) {
        $productId = (int)$_POST["removeProduct"];

        unset($_SESSION["cart"][$productId]);

        header("Location: cart.php");
        exit();
    }

    // Update Quantity
    if (isset($_POST["updateQuantity"])) {
        $productId = (int)$_POST["productId"];
        $quantity = (int)$_POST["quantity"];

        if (isset($_SESSION["cart"][$productId])) {

            if ($quantity <= 0) {
                unset($_SESSION["cart"][$productId]);
            } else {
                $_SESSION["cart"][$productId]["quantity"] = $quantity;
            }
        }

        header("Location: cart.php");
        exit();
    }
}

// Refresh Cart Data
$cart = $_SESSION["cart"] ?? [];

$totalItems = 0;
$totalAmount = 0;

foreach ($cart as $item) {
    $totalItems += $item["quantity"];
    $totalAmount += $item["price"] * $item["quantity"];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Shopping Cart</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Shopping Management System</h1>

    <nav>
        <a href="login.php">Home</a>

        <?php if (isset($_SESSION["admin_logged_in"])) { ?>
            <a href="dashboard.php">Dashboard</a>
        <?php } ?>

        <a href="products.php">Products</a>
        <a href="cart.php">Cart</a>

        <?php if (isset($_SESSION["admin_logged_in"])) { ?>
            <a href="admin.php">Admin</a>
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

                            <form action="cart.php" method="POST">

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

                            <form action="cart.php" method="POST">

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

                <form action="cart.php" method="POST">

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

                <a href="receipt.php" class="checkout-btn">
                    Proceed to Checkout
                </a>

            <?php } else { ?>

                <button class="checkout-btn" disabled>
                    Proceed to Checkout
                </button>

            <?php } ?>

            <a href="products.php" class="continue-btn">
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
