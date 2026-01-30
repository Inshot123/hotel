<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $type = $_POST['type'];

    if ($type == 'register') {
        $fname = mysqli_real_escape_string($conn, $_POST['fname']);
        $lname = mysqli_real_escape_string($conn, $_POST['lname']);
        $phone = mysqli_real_escape_string($conn, $_POST['phone']);
        $email = mysqli_real_escape_string($conn, $_POST['regEmail']);
        $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (firstname, lastname, phone, email, password) VALUES ('$fname', '$lname', '$phone', '$email', '$pass')";
        if (mysqli_query($conn, $sql)) {
            $_SESSION['user_id'] = mysqli_insert_id($conn);
            $_SESSION['user_name'] = $fname;
            header("Location: dashboard.php");
        } else {
            header("Location: index.php?reg_failed=true");
        }
    }

    if ($type == 'login') {
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $pass  = $_POST['password'];

        $result = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($pass, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['firstname'];
            header("Location: dashboard.php");
        } else {
            header("Location: index.php?login_failed=true");
        }
    }
}
?>