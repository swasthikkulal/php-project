<?php
include "../../config.php";

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // 1. Basic empty check
    if (empty($name) || empty($email) || empty($phone) || empty($address) || empty($password)) {
        echo "<script>alert('All fields are required'); window.location.href='../register.php';</script>";
        exit;
    }

    // 2. Email format check
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format'); window.location.href='../register.php';</script>";
        exit;
    }

    // 3. Password length check (8 characters)
    if (strlen($password) < 8) {
        echo "<script>alert('Password must be at least 8 characters long'); window.location.href='../register.php';</script>";
        exit;
    }

    // 4. Password match check
    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match'); window.location.href='../register.php';</script>";
        exit;
    }

    // 5. Phone number length check (10 digits)
    if (strlen($phone) !== 10 || !ctype_digit($phone)) {
        echo "<script>alert('Phone number must be exactly 10 digits'); window.location.href='../register.php';</script>";
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 6. Check if email exists
    $check = $admin->ret("SELECT * FROM users WHERE email = '$email'");
    if ($check->rowCount() > 0) {
        echo "<script>alert('Email already registered'); window.location.href='../register.php';</script>";
        exit;
    }

    $admin->cud("INSERT INTO users (name, email, phone, address, password) VALUES ('$name', '$email', '$phone', '$address', '$hashed_password')", "Registration Successful");
    echo "<script>alert('Registration Successful! Please Login.'); window.location.href='../login.php';</script>";
}
?>
