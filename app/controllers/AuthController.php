
<?php

require_once __DIR__ . "/../models/UserModel.php";

class AuthController
{
    private $userModel;

    function __construct()
    {
        $this->userModel = new UserModel();
    }

    // Customer Login
    function customerLogin($userId, $password)
    {
        $customer = $this->userModel->getCustomerByUserId($userId);

        if ($customer && password_verify($password, $customer["password"])) {

            session_regenerate_id(true);

            $_SESSION["customer_logged_in"] = true;
            $_SESSION["customer_id"] = $customer["id"];
            $_SESSION["customer_name"] = $customer["name"];
            $_SESSION["customer_user_id"] = $customer["user_id"];

            $this->userModel->closeConnection();

            header("Location: products_mvc.php");
            exit();

        }

        $this->userModel->closeConnection();

        echo "<script>
            alert('Invalid User ID or Password!');
            window.location.href = 'login_mvc.php';
        </script>";

        exit();
    }

    // Customer Registration
    function customerRegister($name, $userId, $email, $password, $confirmPassword)
    {
        $errors = [];

        if (empty($name) || empty($userId) || empty($email) ||
            empty($password) || empty($confirmPassword)) {

            $errors[] = "All fields are required.";

        }

        if (!preg_match("/^[a-zA-Z ]+$/", $name)) {
            $errors[] = "Name can contain only letters and spaces.";
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email address.";
        }

        if ($password !== $confirmPassword) {
            $errors[] = "Passwords do not match.";
        }

        if (strlen($password) < 6) {
            $errors[] = "Password must be at least 6 characters.";
        }

        if (count($errors) > 0) {
            $this->userModel->closeConnection();

            echo "<script>
                alert(" . json_encode(implode("\n", $errors)) . ");
                window.location.href = 'login_mvc.php';
            </script>";

            exit();
        }

        if ($this->userModel->checkCustomerExists($userId, $email)) {

            $this->userModel->closeConnection();

            echo "<script>
                alert('User ID or Email already exists!');
                window.location.href = 'login_mvc.php';
            </script>";

            exit();
        }

        $success = $this->userModel->registerCustomer(
            $name,
            $userId,
            $email,
            $password
        );

        $this->userModel->closeConnection();

        if ($success) {

            echo "<script>
                alert('Registration Successful!');
                window.location.href = 'login_mvc.php';
            </script>";

        } else {

            echo "<script>
                alert('Registration Failed!');
                window.location.href = 'login_mvc.php';
            </script>";

        }

        exit();
    }
}

?>
