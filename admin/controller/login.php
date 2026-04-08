<?php
include "../../config.php";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $admin->ret("SELECT * FROM admin WHERE email = '$email'");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row && password_verify($password, $row['password'])) {
        $_SESSION['admin_id'] = $row['id'];
        $_SESSION['admin_name'] = $row['name'];
        echo "<script>alert('Login Successful'); window.location.href='../dashboard.php';</script>";
    }
    else {
        echo "<script>alert('Invalid Email or Password'); window.location.href='../login.php';</script>";
    }
}
?>
