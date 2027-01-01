
<?php

require_once __DIR__ . "/../models/ProductModel.php";

class ProductController
{
    private $productModel;

    function __construct()
    {
        $this->productModel = new ProductModel();
    }

    // Show All Products
    function showProducts()
    {
        return $this->productModel->getAllProducts();
    }

    // Add Product to Cart
    function addToCart($productId)
    {
        $product = $this->productModel->getProductById($productId);

        if ($product) {

            if (!isset($_SESSION["cart"])) {
                $_SESSION["cart"] = [];
            }

            if (isset($_SESSION["cart"][$productId])) {

                $_SESSION["cart"][$productId]["quantity"]++;

            } else {

                $_SESSION["cart"][$productId] = [
                    "id" => $product["id"],
                    "name" => $product["name"],
                    "price" => $product["price"],
                    "image" => $product["image"],
                    "quantity" => 1
                ];

            }
        }

        $this->productModel->closeConnection();

        header("Location: cart_mvc.php");
        exit();
    }

    // Close Database Connection
    function closeConnection()
    {
        $this->productModel->closeConnection();
    }
}

?>
