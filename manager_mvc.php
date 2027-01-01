
<?php

session_start();

// Login Check
if (
    !isset($_SESSION["manager_logged_in"]) ||
    $_SESSION["manager_logged_in"] !== true
) {
    header("Location: login_mvc.php");
    exit();
}


require_once __DIR__ . "/app/controllers/ManagerController.php";

$managerController = new ManagerController();

// Get Manager Dashboard Data
$managerData = $managerController->showManagerDashboard();

$products = $managerData["products"];
$customers = $managerData["customers"];
$categories = $managerData["categories"];


$managerController->closeConnection();


require_once __DIR__ . "/app/views/manager_view.php";

?>
