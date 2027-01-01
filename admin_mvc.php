
<?php

session_start();

// Admin Login Check
if (
    !isset($_SESSION["admin_logged_in"]) ||
    $_SESSION["admin_logged_in"] !== true
) {
    header("Location: login_mvc.php");
    exit();
}

// Load Admin Controller
require_once __DIR__ . "/app/controllers/AdminController.php";

$adminController = new AdminController();

$productError = "";

// Handle Add Product
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["productName"] ?? "");
    $price = $_POST["productPrice"] ?? "";
    $category = $_POST["productCategory"] ?? "";
    $image = trim($_POST["productImage"] ?? "");

    $productError = $adminController->addProduct(
        $name,
        $category,
        $price,
        $image
    );

}

// Get Products
$products = $adminController->showProducts();

// Close Database Connection
$adminController->closeConnection();

// Load Admin View
require_once __DIR__ . "/app/views/admin_view.php";

?>
