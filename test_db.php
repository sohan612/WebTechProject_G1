<?php

require_once "db_connection.php";

$db = new DatabaseConnection();

$conn = $db->openConnection();

echo "Database Connected Successfully!";

?>