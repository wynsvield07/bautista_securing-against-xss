<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");

    exit();

}

include '../config/database.php';

$query = "SELECT orders.*, customers.name, users.first_name 

          FROM orders 

          JOIN customers ON orders.customer_id = customers.customer_id

          LEFT JOIN users ON orders.added_by = users.user_id";

$stmt = $conn->prepare($query);

$stmt->execute();

?>

<h2>Orders</h2>

<table border="1">

<tr>

    <th>ID</th>

    <th>Order</th>

    <th>Price</th>

    <th>Customer</th>

    <th>Added By</th>

    <th>Last Updated</th>

    <th>Actions</th>

</tr>

<?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>

<tr>

    <td><?= $row['order_id'] ?></td>

    <td><?= $row['order_name'] ?></td>

    <td><?= $row['price'] ?></td>

    <td><?= $row['name'] ?></td>

    <td><?= $row['first_name'] ?></td>

    <td><?= $row['last_updated'] ?></td>

    <td>

        <a href="update.php?id=<?= $row['order_id'] ?>">Edit</a> |

        <a href="delete.php?id=<?= $row['order_id'] ?>">Delete</a>

    </td>

</tr>

<?php } ?>

</table>

<a href="create.php">Add Order</a><br>

<a href="../index.php">Home</a>