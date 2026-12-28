
<?php

session_start();

if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
    header("Location: login.php");
    exit();
}

require_once "db_connection.php";

$db = new DatabaseConnection();
$conn = $db->openConnection();

$productError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["productName"] ?? "");
    $price = $_POST["productPrice"] ?? "";
    $category = $_POST["productCategory"] ?? "";
    $image = trim($_POST["productImage"] ?? "");

    $allowedCategories = [
        "Electronics",
        "Clothing",
        "Food",
        "Accessories",
        "Others"
    ];

    if (empty($name)) {

        $productError = "Product name is required.";

    } elseif (!is_numeric($price) || $price <= 0) {

        $productError = "Please enter a valid price.";

    } elseif (!in_array($category, $allowedCategories)) {

        $productError = "Please select a valid category.";

    } elseif (strlen($name) > 100) {

        $productError = "Product name is too long.";

    } else {

        $sql = "INSERT INTO products (name, category, price, quantity, image)
                VALUES (?, ?, ?, 0, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param("ssds", $name, $category, $price, $image);

        if ($stmt->execute()) {

            $productError = "Product Added Successfully!";

        } else {

            $productError = "Product could not be added.";

        }

        $stmt->close();
    }
}

$sql = "SELECT * FROM products ORDER BY id DESC";
$result = $conn->query($sql);
echo "Total Products: " . $result->num_rows;
?>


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
    <a href="index.html">Home</a>
    <a href="dashboard.php">Dashboard</a>
    <a href="products.php">Products</a>
    <a href="cart.php">Cart</a>
    <a href="admin.php">Admin</a>
</nav>
    </header>

    <main class="admin-container">

        <h2>Admin Panel</h2>
        <?php if (!empty($productError)) { ?>
        <p><?php echo htmlspecialchars($productError); ?></p>
        <?php } ?>
        <p>Manage your shopping products here.</p>

        <!-- Add Product Form,, -->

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

        <!-- Product List -->
<div class="admin-product-grid">

    <?php while ($product = $result->fetch_assoc()) { ?>

        <div class="admin-product-card">

            <?php if (!empty($product["image"])) { ?>
                <img src="<?php echo htmlspecialchars($product["image"]); ?>"
                     alt="<?php echo htmlspecialchars($product["name"]); ?>">
            <?php } ?>

            <h4><?php echo htmlspecialchars($product["name"]); ?></h4>

            <p>Price: ৳<?php echo $product["price"]; ?></p>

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
