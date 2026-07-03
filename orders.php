<?php
include 'db_connect.php';

$sql = "SELECT Orders.order_id, Users.name, Orders.order_date, Orders.total_amount, Orders.status
        FROM Orders
        JOIN Users ON Orders.user_id = Users.user_id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Orders</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <a href="index.php">Products</a> |
    <a href="orders.php">Orders</a> |
    <a href="add_product.php">Add Product</a>
</nav>
<hr>

<h2>Order List</h2>

<table border="1">
<tr>
    <th>Order ID</th>
    <th>Customer Name</th>
    <th>Order Date</th>
    <th>Total Amount</th>
    <th>Status</th>
</tr>

<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row["order_id"]."</td>
                <td>".$row["name"]."</td>
                <td>".$row["order_date"]."</td>
                <td>".$row["total_amount"]."</td>
                <td>".$row["status"]."</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No orders found</td></tr>";
}
?>

</table>

</body>
</html>