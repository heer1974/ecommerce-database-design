-- Show all products
SELECT * FROM Products;

-- Show orders with user names
SELECT Users.name, Orders.order_id, Orders.order_date, Orders.total_amount
FROM Orders
JOIN Users ON Orders.user_id = Users.user_id;

-- Total orders per user
SELECT Users.name, COUNT(Orders.order_id) AS total_orders
FROM Users
LEFT JOIN Orders ON Users.user_id = Orders.user_id
GROUP BY Users.name;

-- Total revenue from completed orders
SELECT SUM(total_amount) AS total_revenue
FROM Orders
WHERE status = 'Completed';

-- Detailed order information
SELECT 
    Users.name AS customer_name,
    Products.name AS product_name,
    Order_Items.quantity,
    Order_Items.price,
    Orders.order_date
FROM Order_Items
JOIN Orders ON Order_Items.order_id = Orders.order_id
JOIN Users ON Orders.user_id = Users.user_id
JOIN Products ON Order_Items.product_id = Products.product_id;