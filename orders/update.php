<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");

    exit();

}

include '../config/database.php';

$id = $_GET['id'];

if ($_POST) {

    $order_name = $_POST['order_name'];

    $price = $_POST['price'];

    $query = "UPDATE orders SET order_name=:order_name, price=:price WHERE order_id=:id";

    $stmt = $conn->prepare($query);

    $stmt->bindParam(':order_name', $order_name);

    $stmt->bindParam(':price', $price);

    $stmt->bindParam(':id', $id);

    $stmt->execute();

}

$query = "SELECT * FROM orders WHERE order_id=:id";

$stmt = $conn->prepare($query);

$stmt->bindParam(':id', $id);

$stmt->execute();

$row = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<h2>Update Order</h2>

<form method="POST">

    Order Name: <input type="text" name="order_name" value="<?= $row['order_name'] ?>"><br>

    Price: <input type="text" name="price" value="<?= $row['price'] ?>"><br>

    <button type="submit">Update</button>

</form>

<a href="read.php">Back</a>