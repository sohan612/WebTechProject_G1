
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manager Dashboard | Smart Bazaaar</title>

    <link rel="stylesheet" href="manager.css">
</head>

<body>

    <h1>Manager Dashboard</h1>

    <h2>Welcome Manager!</h2>

    <h3>1. Product List</h3>

    <?php foreach ($products as $product) { ?>

        <p>
            <?php echo htmlspecialchars($product["name"]); ?> -
            <?php echo htmlspecialchars($product["category"]); ?> -
            <?php echo htmlspecialchars($product["price"]); ?>
        </p>

    <?php } ?>

    <h3>2. Customer List</h3>

    <?php foreach ($customers as $customer) { ?>

        <p>
            <?php echo htmlspecialchars($customer["name"]); ?> -
            <?php echo htmlspecialchars($customer["email"]); ?>
        </p>

    <?php } ?>

    <h3>3. Category List</h3>

    <?php foreach ($categories as $category) { ?>

        <p>
            <?php echo htmlspecialchars($category["category"]); ?>
        </p>

    <?php } ?>

    <br>

    <a href="logout_mvc.php">Logout</a>

</body>

</html>
