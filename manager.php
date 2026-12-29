
<?php

session_start();

if (!isset($_SESSION["manager_logged_in"])) {
    header("Location: login.php");
    exit();
}

include "db_connection.php";

$db = new DatabaseConnection();
$conn = $db->openConnection();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Manager Dashboard</title>
    <link rel="stylesheet" href="manager.css">
</head>

<body>

    <h1>Manager Dashboard</h1>

    <h2>Welcome Manager!</h2>

    <h3>1. Product List</h3>

    <?php

    $sql = "SELECT * FROM products";
    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {

        echo $row["name"] . " - ";
        echo $row["category"] . " - ";
        echo $row["price"] . "<br>";

    }

    ?>

    <h3>2. Customer List</h3>

    <?php

    $sql = "SELECT * FROM customers";
    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {

        echo $row["name"] . " - ";
        echo $row["email"] . "<br>";

    }

    ?>

    <h3>3. Category List</h3>

    <?php

    $sql = "SELECT DISTINCT category FROM products";
    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {

        echo $row["category"] . "<br>";

    }

    ?>

    <br>

    <a href="logout.php">Logout</a>

</body>
</html>

<?php
$conn->close();
?>
