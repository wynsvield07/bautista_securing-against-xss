<?php

session_start();

include '../config/database.php';

if ($_POST) {

    $fname = $_POST['first_name'];

    $lname = $_POST['last_name'];

    $email = $_POST['email'];

    $password = $_POST['password'];

    // PASSWORD SECURITY VALIDATION
    if (
        strlen($password) < 8 ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[0-9]/', $password)
    ) {

        echo "Password must be at least 8 characters with uppercase, lowercase, and number.";

        exit();
    }

    // HASH PASSWORD
    $password = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO users (first_name, last_name, email, password)

              VALUES (:fname, :lname, :email, :password)";

    $stmt = $conn->prepare($query);

    $stmt->bindParam(':fname', $fname);

    $stmt->bindParam(':lname', $lname);

    $stmt->bindParam(':email', $email);

    $stmt->bindParam(':password', $password);

    $stmt->execute();

    echo "Registered successfully!";

}

?>

<form method="POST">

    First Name:
    <input type="text" name="first_name"><br><br>

    Last Name:
    <input type="text" name="last_name"><br><br>

    Email:
    <input type="text" name="email"><br><br>

    Password:
    <input type="password" name="password"><br><br>

    <button type="submit">Register</button>

</form>

<br>

<a href="login.php">Login</a>