<?php

session_start();

include '../config/database.php';

if ($_POST) {

    $email = $_POST['email'];

    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email = :email";

    $stmt = $conn->prepare($query);

    $stmt->bindParam(':email', $email);

    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['user_id'];

        $_SESSION['name'] = $user['first_name'];

        header("Location: ../index.php");

    } else {

        echo "Invalid login!";

    }

}

?>

<form method="POST">

    Email: <input type="text" name="email"><br>

    Password: <input type="password" name="password"><br>

    <button type="submit">Login</button>

</form>