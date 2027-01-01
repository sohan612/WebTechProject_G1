<?php

class ReceiptModel
{
    function createReceipt()
    {
        date_default_timezone_set("Asia/Dhaka");
        if (!empty($_SESSION["cart"])) {

            $_SESSION["last_receipt"] = $_SESSION["cart"];

            $_SESSION["invoice_number"] = "SB" . time();

            $_SESSION["receipt_date"] = date("d-m-Y h:i A");

            unset($_SESSION["cart"]);
        }

        $receiptItems = $_SESSION["last_receipt"] ?? [];

        $invoiceNumber = $_SESSION["invoice_number"] ?? "";
        $receiptDate = $_SESSION["receipt_date"] ?? "";

        if (empty($receiptItems)) {
            return null;
        }

        $totalItems = 0;
        $grandTotal = 0;

        foreach ($receiptItems as $item) {

            $totalItems += (int)$item["quantity"];

            $grandTotal +=
                (float)$item["price"] * (int)$item["quantity"];
        }

        return [
            "receiptItems" => $receiptItems,
            "invoiceNumber" => $invoiceNumber,
            "receiptDate" => $receiptDate,
            "totalItems" => $totalItems,
            "grandTotal" => $grandTotal
        ];
    }
}

?>