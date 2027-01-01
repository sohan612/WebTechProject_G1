
<?php

require_once __DIR__ . "/DatabaseConnection.php";

class ProductModel
{
    private $connection;

    function __construct()
    {
        $database = new DatabaseConnection();
        $this->connection = $database->openConnection();
    }

    // Get All Products
    function getAllProducts()
    {
        $sql = "SELECT * FROM products ORDER BY id DESC";

        $result = $this->connection->query($sql);

        $products = [];

        while ($product = $result->fetch_assoc()) {
            $products[] = $product;
        }

        return $products;
    }

    // Get Product By ID
    function getProductById($productId)
    {
        $sql = "SELECT * FROM products WHERE id = ?";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $productId);
        $stmt->execute();

        $result = $stmt->get_result();

        $product = $result->fetch_assoc();

        $stmt->close();

        return $product;
    }

    
    function closeConnection()
    {
        $this->connection->close();
    }
}

?>
