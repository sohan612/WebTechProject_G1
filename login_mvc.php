
<?php

session_start();

require_once __DIR__ . "/app/controllers/AuthController.php";

$adminError = "";
$managerError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $authController = new AuthController();

    // Customer Login
    if (isset($_POST["customerLoginId"])) {

        $userId = trim($_POST["customerLoginId"]);
        $password = $_POST["customerLoginPassword"];

        if (empty($userId) || empty($password)) {

            echo "<script>
                alert('Please enter User ID and Password.');
                window.location.href = 'login_mvc.php';
            </script>";
            exit();

        }

        $authController->customerLogin($userId, $password);

    }

    // Customer Registration
    if (isset($_POST["registerName"])) {

        $name = trim($_POST["registerName"]);
        $userId = trim($_POST["registerUserId"]);
        $email = trim($_POST["registerEmail"]);
        $password = $_POST["registerPassword"];
        $confirmPassword = $_POST["confirmPassword"];

        $authController->customerRegister(
            $name,
            $userId,
            $email,
            $password,
            $confirmPassword
        );

    }

    // Admin Login
    if (isset($_POST["adminId"])) {

        $adminId = trim($_POST["adminId"]);
        $adminPassword = $_POST["adminPassword"];

        if (empty($adminId) || empty($adminPassword)) {

            $adminError = "Please enter Admin ID and Password.";

        } elseif ($adminId == "admin" && $adminPassword == "admin123") {

            $_SESSION["admin_logged_in"] = true;

            header("Location: dashboard_mvc.php");
            exit();

        } else {

            $adminError = "Invalid Admin ID or Password!";

        }
    }

    // Manager Login
    if (isset($_POST["managerId"])) {

        $managerId = trim($_POST["managerId"]);
        $managerPassword = $_POST["managerPassword"];

        if (empty($managerId) || empty($managerPassword)) {

            $managerError = "Please enter Manager ID and Password.";

        } elseif ($managerId == "manager" && $managerPassword == "manager123") {

            $_SESSION["manager_logged_in"] = true;

            header("Location: manager_mvc.php");
            exit();

        } else {

            $managerError = "Invalid Manager ID or Password!";

        }
    }
}

require_once __DIR__ . "/app/views/login_view.php";

?>
