<?php

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: ../auth/login.php");

    exit();

}

include '../config/database.php';

$customers = $conn->query("SELECT * FROM customers")->fetchAll(PDO::FETCH_ASSOC);

if ($_POST) {

    $order_name = $_POST['order_name'];

    $price = $_POST['price'];

    $customer_id = $_POST['customer_id'];

    $user_id = $_SESSION['user_id'];

    $query = "INSERT INTO orders (order_name, price, customer_id, added_by)

              VALUES (:order_name, :price, :customer_id, :user_id)";

    $stmt = $conn->prepare($query);

    $stmt->bindParam(':order_name', $order_name);

    $stmt->bindParam(':price', $price);

    $stmt->bindParam(':customer_id', $customer_id);

    $stmt->bindParam(':user_id', $user_id);

    $stmt->execute();

}

?>

<h2>Add Order</h2>

<form method="POST">

    Order Name: <input type="text" name="order_name"><br>

    Price: <input type="text" name="price"><br>

    Customer:

    <select name="customer_id">

        <?php foreach ($customers as $c) { ?>

            <option value="<?= $c['customer_id'] ?>">

                <?= $c['name'] ?>

            </option>

        <?php } ?>

    </select><br>

    <button type="submit">Add</button>

</form>

<a href="read.php">Back</a>