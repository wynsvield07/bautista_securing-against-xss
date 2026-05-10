<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");

    exit();

}

include '../config/database.php';

$query = "SELECT customers.*, users.first_name 

          FROM customers

          LEFT JOIN users ON customers.added_by = users.user_id";

$stmt = $conn->prepare($query);

$stmt->execute();

?>

<h2>Customers</h2>

<table border="1">

<tr>

    <th>ID</th>

    <th>Name</th>

    <th>Email</th>

    <th>Added By</th>

    <th>Last Updated</th>

    <th>Actions</th>

</tr>

<?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { ?>

<tr>

    <td><?= $row['customer_id'] ?></td>

    <td><?= htmlspecialchars($row['name']) ?></td>

    <td><?= htmlspecialchars($row['email']) ?></td>

    <td><?= htmlspecialchars($row['first_name']) ?></td>

    <td><?= $row['last_updated'] ?></td>

    <td>

        <a href="update.php?id=<?= $row['customer_id'] ?>">Edit</a> |

        <a href="delete.php?id=<?= $row['customer_id'] ?>">Delete</a>

    </td>

</tr>

<?php } ?>

</table>

<a href="create.php">Add Customer</a><br>

<a href="../index.php">Home</a>