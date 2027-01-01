<?php

session_start();

if (
    !isset($_SESSION["admin_logged_in"]) &&
    !isset($_SESSION["customer_logged_in"])
) {
    header("Location: login_mvc.php");
    exit();
}

require_once __DIR__ . "/app/controllers/ReceiptController.php";

$receiptController = new ReceiptController();

$receiptData = $receiptController->showReceipt();

if ($receiptData === null) {
    header("Location: products_mvc.php");
    exit();
}

$receiptItems = $receiptData["receiptItems"];
$invoiceNumber = $receiptData["invoiceNumber"];
$receiptDate = $receiptData["receiptDate"];
$totalItems = $receiptData["totalItems"];
$grandTotal = $receiptData["grandTotal"];

require_once __DIR__ . "/app/views/receipt_view.php";

?>