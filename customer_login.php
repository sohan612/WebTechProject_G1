
<?php

session_start();

require_once "db_connection.php";

$db = new DatabaseConnection();
$conn = $db->openConnection();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $userId = trim($_POST["customerLoginId"]);
    $password = $_POST["customerLoginPassword"];

    if (empty($userId) || empty($password)) {

        echo "<script>
            alert('Please enter User ID and Password.');
            window.location.href = 'login.php';
        </script>";
        exit();

    }

    $sql = "SELECT * FROM customers WHERE user_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $userId);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $customer = $result->fetch_assoc();

        if (password_verify($password, $customer["password"])) {

            session_regenerate_id(true);

            $_SESSION["customer_logged_in"] = true;
            $_SESSION["customer_id"] = $customer["id"];
            $_SESSION["customer_name"] = $customer["name"];
            $_SESSION["customer_user_id"] = $customer["user_id"];

            $stmt->close();
            $conn->close();

            header("Location: products.php");
            exit();

        } else {

            echo "<script>
                alert('Invalid User ID or Password!');
                window.location.href = 'login.php';
            </script>";
            exit();

        }

    } else {

        echo "<script>
            alert('Invalid User ID or Password!');
            window.location.href = 'login.php';
        </script>";
        exit();

    }

    $stmt->close();

}

$conn->close();

?>
