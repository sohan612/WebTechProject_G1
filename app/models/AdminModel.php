
<?php

require_once __DIR__ . "/DatabaseConnection.php";

class AdminModel {

    private $connection;

    function __construct() {

        $database = new DatabaseConnection();
        $this->connection = $database->openConnection();

    }

    function addProduct($name, $category, $price, $image) {

        $sql = "INSERT INTO products (name, category, price, quantity, image)
                VALUES (?, ?, ?, 0, ?)";

        $stmt = $this->connection->prepare($sql);

        $stmt->bind_param("ssds", $name, $category, $price, $image);

        $success = $stmt->execute();

        $stmt->close();

        return $success;

    }

    function getAllProducts() {

        $sql = "SELECT * FROM products ORDER BY id DESC";

        $result = $this->connection->query($sql);

        $products = [];

        while ($product = $result->fetch_assoc()) {

            $products[] = $product;

        }

        return $products;

    }

    function closeConnection() {

        $this->connection->close();

    }

}

?>
