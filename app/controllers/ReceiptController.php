<?php

require_once __DIR__ . "/../models/ReceiptModel.php";

class ReceiptController
{
    private $receiptModel;

    function __construct()
    {
        $this->receiptModel = new ReceiptModel();
    }

    function showReceipt()
    {
        return $this->receiptModel->createReceipt();
    }
}

?>