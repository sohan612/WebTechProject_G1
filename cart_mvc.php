
<?php

session_start();


if (
    !isset($_SESSION["admin_logged_in"]) &&
    !isset($_SESSION["customer_logged_in"])
) {
    header("Location: login_mvc.php");
    exit();
}

//Include Cart Controller

require_once __DIR__ . "/app/controllers/CartController.php";

$cartController = new CartController();

//Cart Actions

$cartController->handleCartAction();

//Cart Data

$cartData = $cartController->showCart();

$cart = $cartData["cart"];
$totalItems = $cartData["totalItems"];
$totalAmount = $cartData["totalAmount"];

// Load View

require_once __DIR__ . "/app/views/cart_view.php";

?>
