
<?php

session_start();

if (
    !isset($_SESSION["admin_logged_in"]) &&
    !isset($_SESSION["customer_logged_in"])
) {
    header("Location: login.php");
    exit();
}

require_once "db_connection.php";

$db = new DatabaseConnection();
$conn = $db->openConnection();


// Add Product to Cart

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["product_id"])) {

    $productId = (int)$_POST["product_id"];

    $sql = "SELECT * FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $productId);
    $stmt->execute();

    $cartResult = $stmt->get_result();

    if ($product = $cartResult->fetch_assoc()) {

        if (!isset($_SESSION["cart"])) {
            $_SESSION["cart"] = [];
        }

        if (isset($_SESSION["cart"][$productId])) {

            $_SESSION["cart"][$productId]["quantity"]++;

        } else {

            $_SESSION["cart"][$productId] = [
                "id" => $product["id"],
                "name" => $product["name"],
                "price" => $product["price"],
                "image" => $product["image"],
                "quantity" => 1
            ];

        }
    }

    $stmt->close();

    header("Location: cart.php");
    exit();
}


// Get All Products

$sql = "SELECT * FROM products ORDER BY id DESC";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Products | Smart Bazaaar</title>

    <link rel="stylesheet" href="style.css">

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
                Showing <?php echo $result->num_rows; ?> Products
            </p>

        </div>


        <!-- Products -->

        <section class="section">

            <div class="product-grid" id="allProducts">

                <?php if ($result->num_rows > 0) { ?>

                    <?php while ($product = $result->fetch_assoc()) { ?>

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


                            <!-- Add to Cart -->

                            <form action="products.php" method="POST">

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
