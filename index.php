<?php
include 'db_connect.php';

$sql = "SELECT * FROM Products";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>E-commerce - Products</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
    <a href="index.php">Products</a> |
    <a href="orders.php">Orders</a> |
    <a href="add_product.php">Add Product</a>
</nav>
<hr>
<h2>Product List</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Description</th>
    <th>Price</th>
    <th>Stock</th>
</tr>

<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row["product_id"]."</td>
                <td>".$row["name"]."</td>
                <td>".$row["description"]."</td>
                <td>".$row["price"]."</td>
                <td>".$row["stock_quantity"]."</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No products found</td></tr>";
}
?>

</table>

</body>
</html>