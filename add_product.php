<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category_id = $_POST['category_id'];

    $sql = "INSERT INTO Products (name, description, price, stock_quantity, category_id)
            VALUES ('$name', '$description', '$price', '$stock', '$category_id')";

    if ($conn->query($sql) === TRUE) {
        echo "<p style='color:green;'>Product added successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="index.php">Products</a> |
    <a href="orders.php">Orders</a> |
    <a href="add_product.php">Add Product</a>
</nav>
<hr>

<h2>Add New Product</h2>

<form method="POST">
    Name: <input type="text" name="name" required><br><br>
    Description: <input type="text" name="description" required><br><br>
    Price: <input type="number" step="0.01" name="price" required><br><br>
    Stock: <input type="number" name="stock" required><br><br>
    Category ID (1 = Electronics, 2 = Clothing):
    <input type="number" name="category_id" required><br><br>

    <input type="submit" value="Add Product">
</form>

</body>
</html>