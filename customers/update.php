<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");

    exit();

}

include '../config/database.php';

$id = $_GET['id'];

if ($_POST) {

    $name = $_POST['name'];

    $email = $_POST['email'];

    $query = "UPDATE customers SET name=:name, email=:email WHERE customer_id=:id";

    $stmt = $conn->prepare($query);

    $stmt->bindParam(':name', $name);

    $stmt->bindParam(':email', $email);

    $stmt->bindParam(':id', $id);

    $stmt->execute();

}

$query = "SELECT * FROM customers WHERE customer_id=:id";

$stmt = $conn->prepare($query);

$stmt->bindParam(':id', $id);

$stmt->execute();

$row = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<h2>Update Customer</h2>

<form method="POST">

    Name: <input type="text" name="name" value="<?= $row['name'] ?>"><br>

    Email: <input type="text" name="email" value="<?= $row['email'] ?>"><br>

    <button type="submit">Update</button>

</form>

<a href="read.php">Back</a>