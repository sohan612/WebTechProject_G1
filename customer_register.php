
<?php

require_once "db_connection.php";

$db = new DatabaseConnection();
$conn = $db->openConnection();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get Form Data
    $name = trim($_POST["registerName"]);
    $userId = trim($_POST["registerUserId"]);
    $email = trim($_POST["registerEmail"]);
    $password = $_POST["registerPassword"];
    $confirmPassword = $_POST["confirmPassword"];

    // Empty Field Validation
    if (
        empty($name) ||
        empty($userId) ||
        empty($email) ||
        empty($password) ||
        empty($confirmPassword)
    ) {

        $error = "All fields are required.";

    }

  
    elseif (!preg_match("/^[a-zA-Z ]+$/", $name)) {

        $error = "Please enter a valid name.";

    }

   
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email.";

    }

   
    elseif ($password != $confirmPassword) {

        $error = "Passwords do not match.";

    }

    elseif (strlen($password) < 6) {

        $error = "Password must be at least 6 characters.";

    }

    else {

     
        $checkSql = "SELECT id FROM customers WHERE user_id = ? OR email = ?";

        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param("ss", $userId, $email);
        $checkStmt->execute();

        $result = $checkStmt->get_result();

        if ($result->num_rows > 0) {

            $error = "User ID or Email already exists.";

        } else {

      
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

   
            $sql = "INSERT INTO customers (name, user_id, email, password)
                    VALUES (?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);

            $stmt->bind_param(
                "ssss",
                $name,
                $userId,
                $email,
                $hashedPassword
            );

            if ($stmt->execute()) {

                echo "<script>
                    alert('Registration Successful! Please Login.');
                    window.location.href = 'login.php';
                </script>";

                exit();

            } else {

                $error = "Registration failed. Please try again.";

            }

            $stmt->close();

        }

        $checkStmt->close();

    }

    if (!empty($error)) {

        echo "<script>
            alert(" . json_encode($error) . ");
            window.location.href = 'login.php';
        </script>";

        exit();

    }

}

$conn->close();

?>
