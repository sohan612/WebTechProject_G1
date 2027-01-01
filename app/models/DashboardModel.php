
<?php

require_once __DIR__ . "/DatabaseConnection.php";

class DashboardModel
{
    private $connection;

    function __construct()
    {
        $database = new DatabaseConnection();
        $this->connection = $database->openConnection();
    }

    function getTotalProducts()
    {
        $sql = "SELECT COUNT(*) AS total FROM products";
        $result = $this->connection->query($sql);
        $row = $result->fetch_assoc();

        return $row["total"];
    }

    function getTotalCategories()
    {
        $sql = "SELECT COUNT(DISTINCT category) AS total FROM products";
        $result = $this->connection->query($sql);
        $row = $result->fetch_assoc();

        return $row["total"];
    }

    function getRecentProducts()
    {
        $sql = "SELECT * FROM products ORDER BY id DESC LIMIT 4";
        $result = $this->connection->query($sql);

        $products = [];

        while ($product = $result->fetch_assoc()) {
            $products[] = $product;
        }

        return $products;
    }

    function closeConnection()
    {
        $this->connection->close();
    }
}

?>
