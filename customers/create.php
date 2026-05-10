<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");

    exit();

}

include '../config/database.php';

if ($_POST) {

    $name = $_POST['name'];

    $email = $_POST['email'];

    $user_id = $_SESSION['user_id'];

    $query = "INSERT INTO customers (name, email, added_by)

              VALUES (:name, :email, :user_id)";

    $stmt = $conn->prepare($query);

    $stmt->bindParam(':name', $name);

    $stmt->bindParam(':email', $email);

    $stmt->bindParam(':user_id', $user_id);

    $stmt->execute();

}

?>

<h2>Add Customer</h2>

<form method="POST">

    Name: <input type="text" name="name"><br>

    Email: <input type="text" name="email"><br>

    <button type="submit">Add</button>

</form>

<a href="read.php">Back</a>