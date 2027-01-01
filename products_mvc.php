
<?php

session_start();

// Check Login Session

if (
    !isset($_SESSION["admin_logged_in"]) &&
    !isset($_SESSION["customer_logged_in"])
) {
    header("Location: login_mvc.php");
    exit();
}

// Include Product Controller

require_once __DIR__ . "/app/controllers/ProductController.php";

$productController = new ProductController();


// Add Product to Cart

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["product_id"])) {

    $productId = (int)$_POST["product_id"];

    $productController->addToCart($productId);

}


// Get All Products

$products = $productController->showProducts();

$productController->closeConnection();


// Load View

require_once __DIR__ . "/app/views/products_view.php";

?>
