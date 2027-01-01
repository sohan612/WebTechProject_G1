
<?php

require_once __DIR__ . "/DatabaseConnection.php";

class ManagerModel
{
    private $connection;

    function __construct()
    {
        $database = new DatabaseConnection();
        $this->connection = $database->openConnection();
    }

   
    function getAllProducts()
    {
        $sql = "SELECT * FROM products";
        $result = $this->connection->query($sql);

        $products = [];

        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }

        return $products;
    }

   
    function getAllCustomers()
    {
        $sql = "SELECT * FROM customers";
        $result = $this->connection->query($sql);

        $customers = [];

        while ($row = $result->fetch_assoc()) {
            $customers[] = $row;
        }

        return $customers;
    }

 
    function getAllCategories()
    {
        $sql = "SELECT DISTINCT category FROM products";
        $result = $this->connection->query($sql);

        $categories = [];

        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }

        return $categories;
    }

    function closeConnection()
    {
        $this->connection->close();
    }
}

?>
