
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

// Load Dashboard Controller
require_once __DIR__ . "/app/controllers/DashboardController.php";

$dashboardController = new DashboardController();

// Get Dashboard Data
$dashboardData = $dashboardController->showDashboard();

$totalProducts = $dashboardData["totalProducts"];

$totalCategories = $dashboardData["totalCategories"];

$recentProducts = $dashboardData["recentProducts"];

// Cart Statistics
$cart = $_SESSION["cart"] ?? [];

$totalCartItems = 0;
$totalCartValue = 0;

foreach ($cart as $item) {

    $quantity = (int)$item["quantity"];
    $price = (float)$item["price"];

    $totalCartItems += $quantity;
    $totalCartValue += $price * $quantity;
}

// Close Database Connection
$dashboardController->closeConnection();

// Load Dashboard View
require_once __DIR__ . "/app/views/dashboard_view.php";

?>
