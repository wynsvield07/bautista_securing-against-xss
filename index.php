<?php
session_start();

// 🔒 Protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

include 'config/database.php';
?>

<h1>Gacha Café System</h1>

<p>Welcome, <?= $_SESSION['name'] ?></p>

<a href="index.php">Home</a> |
<a href="customers/read.php">Customers</a> |
<a href="orders/read.php">Orders</a> |
<a href="auth/logout.php">Logout</a>

<hr>

<h2>Customer Records</h2>

<?php
$query = "SELECT customers.*, users.first_name 
          FROM customers
          LEFT JOIN users ON customers.added_by = users.user_id";

$stmt = $conn->prepare($query);
$stmt->execute();
?>

<table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Added By</th>
    <th>Last Updated</th>
</tr>

<?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
<tr>
    <td><?= $row['customer_id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['email'] ?></td>
    <td><?= $row['first_name'] ?></td>
    <td><?= $row['last_updated'] ?></td>
</tr>
<?php } ?>
</table>

<br><br>

<h2>Order Records</h2>

<?php
$query = "SELECT orders.*, customers.name AS customer_name, users.first_name 
          FROM orders
          JOIN customers ON orders.customer_id = customers.customer_id
          LEFT JOIN users ON orders.added_by = users.user_id";

$stmt = $conn->prepare($query);
$stmt->execute();
?>

<table border="1">
<tr>
    <th>ID</th>
    <th>Order</th>
    <th>Price</th>
    <th>Customer</th>
    <th>Added By</th>
    <th>Last Updated</th>
</tr>

<?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>
<tr>
    <td><?= $row['order_id'] ?></td>
    <td><?= $row['order_name'] ?></td>
    <td><?= $row['price'] ?></td>
    <td><?= $row['customer_name'] ?></td>
    <td><?= $row['first_name'] ?></td>
    <td><?= $row['last_updated'] ?></td>
</tr>
<?php } ?>
</table>