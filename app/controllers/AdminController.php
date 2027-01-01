
<?php

require_once __DIR__ . "/../models/AdminModel.php";

class AdminController {

    private $adminModel;

    function __construct() {

        $this->adminModel = new AdminModel();

    }

    function addProduct($name, $category, $price, $image) {

        $productError = "";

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

        } elseif (!in_array($category, $allowedCategories, true)) {

            $productError = "Please select a valid category.";

        } elseif (strlen($name) > 100) {

            $productError = "Product name is too long.";

        } else {

            if ($this->adminModel->addProduct(
                $name,
                $category,
                $price,
                $image
            )) {

                $productError = "Product Added Successfully!";

            } else {

                $productError = "Product could not be added.";

            }

        }

        return $productError;

    }

    function showProducts() {

        return $this->adminModel->getAllProducts();

    }

    function closeConnection() {

        $this->adminModel->closeConnection();

    }

}

?>
