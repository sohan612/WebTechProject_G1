<?php

require_once "../app/models/DatabaseConnection.php";

$db = new DatabaseConnection();

$conn = $db->openConnection();

echo "Database Connected Successfully!";

?>