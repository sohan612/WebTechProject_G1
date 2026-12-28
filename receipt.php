<?php

session_start();

if (
    !isset($_SESSION["admin_logged_in"]) &&
    !isset($_SESSION["customer_logged_in"])
) {
    header("Location: login.php");
    exit();
}

// Get Cart Data
if (!empty($_SESSION["cart"])) {

    $_SESSION["last_receipt"] = $_SESSION["cart"];

    $_SESSION["invoice_number"] = "SB" . time();

    $_SESSION["receipt_date"] = date("d-m-Y h:i A");

    
    unset($_SESSION["cart"]);
}

// Receipt Data
$receiptItems = $_SESSION["last_receipt"] ?? [];

$invoiceNumber = $_SESSION["invoice_number"] ?? "";
$receiptDate = $_SESSION["receipt_date"] ?? "";

if (empty($receiptItems)) {
    header("Location: products.php");
    exit();
}

// Calculate Total
$totalItems = 0;
$grandTotal = 0;

foreach ($receiptItems as $item) {
    $totalItems += (int)$item["quantity"];
    $grandTotal += (float)$item["price"] * (int)$item["quantity"];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Bazaaar - Receipt</title>

    <link rel="stylesheet" href="style.css">
    
    

</head>
<body>

    <div class="receipt-container">

        <div class="receipt-header">
            <h1>Smart Bazaaar</h1>
            <p>Best Shop Management System</p>
            <p>Thank You For Shopping With Us!</p>
        </div>

        <hr>

        <div class="receipt-info">
          <p>
        <strong>Invoice No:</strong>
        <?php echo htmlspecialchars($invoiceNumber); ?>
    </p>

    <p>
        <strong>Date:</strong>
        <?php echo htmlspecialchars($receiptDate); ?>
    </p>
        </div>

        <hr>

        <h3>Purchase Details</h3>

        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Total</th>
                </tr>
            </thead>

            <tbody>


    <!--For pdf format-->        

    <?php foreach ($receiptItems as $item) { ?>

        <?php
        $price = (float)$item["price"];
        $quantity = (int)$item["quantity"];
        $itemTotal = $price * $quantity;
        ?>

        <tr>
            <td>
                <?php echo htmlspecialchars($item["name"]); ?>
            </td>

            <td>
                ৳<?php echo number_format($price, 2); ?>
            </td>

            <td>
                <?php echo $quantity; ?>
            </td>

            <td>
                ৳<?php echo number_format($itemTotal, 2); ?>
            </td>
        </tr>

    <?php } ?>


<!--For pdf format bill-->
</tbody>
        </table>

        <hr>

<div class="total-section">
    <h3>Total Items: <?php echo $totalItems; ?></h3>

    <h3>
        Grand Total: ৳<?php echo number_format($grandTotal, 2); ?>
    </h3>
</div>
        <div class="receipt-footer">
            <p>Thank You!</p>
            <p>Please Visit Again.</p>
        </div>

        <div class="receipt-buttons">
            <button onclick="window.print()">Print Receipt</button>
          <button onclick="window.location.href='products.php'">
                Back to Home
        </button>
        </div>

    </div>

</body>
</html>
