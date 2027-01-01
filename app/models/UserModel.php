
<?php

require_once __DIR__ . "/DatabaseConnection.php";

class UserModel
{
    private $connection;

    function __construct()
    {
        $database = new DatabaseConnection();
        $this->connection = $database->openConnection();
    }

    // Find customer by User ID
    function getCustomerByUserId($userId)
    {
        $sql = "SELECT * FROM customers WHERE user_id = ?";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("s", $userId);
        $stmt->execute();

        $result = $stmt->get_result();
        $customer = $result->fetch_assoc();

        $stmt->close();

        return $customer;
    }

    // Check duplicate User ID or Email
    function checkCustomerExists($userId, $email)
    {
        $sql = "SELECT id FROM customers WHERE user_id = ? OR email = ?";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("ss", $userId, $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $exists = $result->num_rows > 0;

        $stmt->close();

        return $exists;
    }

    // Register new customer
    function registerCustomer($name, $userId, $email, $password)
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO customers (name, user_id, email, password)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("ssss", $name, $userId, $email, $hashedPassword);

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }

    function closeConnection()
    {
        $this->connection->close();
    }
}

?>
