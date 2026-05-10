<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");

    exit();

}

include '../config/database.php';

$id = $_GET['id'];

$query = "DELETE FROM customers WHERE customer_id=:id";

$stmt = $conn->prepare($query);

$stmt->bindParam(':id', $id);

$stmt->execute();

header("Location: read.php");

?>