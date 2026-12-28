
<?php

require_once "db_connection.php";

$db = new DatabaseConnection();
$conn = $db->openConnection();

$defaultProducts = [

    ["Wireless Headphone", "Electronics", 1500, "🎧", "High quality wireless headphone."],

    ["Smart Watch", "Electronics", 2200, "⌚", "Modern smartwatch for daily use."],

    ["Men's T-Shirt", "Clothing", 650, "👕", "Comfortable cotton t-shirt."],

    ["Backpack", "Clothing", 1200, "🎒", "Stylish backpack for students."],

    ["Running Shoes", "Clothing", 2500, "👟", "Comfortable running shoes."],

    ["Smartphone", "Electronics", 18000, "📱", "Modern smartphone."],

    ["Coffee Mug", "Accessories", 350, "☕", "Simple ceramic coffee mug."],

    ["Laptop", "Electronics", 55000, "💻", "Laptop for study and work."]

];

foreach ($defaultProducts as $product) {

    $name = $product[0];
    $category = $product[1];
    $price = $product[2];
    $icon = $product[3];
    $description = $product[4];

    $check = $conn->prepare(
        "SELECT id FROM products WHERE name = ? AND is_default = 1"
    );

    $check->bind_param("s", $name);
    $check->execute();

    $result = $check->get_result();

    if ($result->num_rows == 0) {

        $sql = "INSERT INTO products
                (name, category, price, quantity, description, icon, is_default)
                VALUES (?, ?, ?, 0, ?, ?, 1)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "ssdss",
            $name,
            $category,
            $price,
            $description,
            $icon
        );

        $stmt->execute();

        $stmt->close();

    }

    $check->close();

}

echo "Default Products Added Successfully!";

$conn->close();

?>
