<?php
include "../../config.php";
$admin = new Admin();

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM admin 
        WHERE username='$username' 
        AND password='$password'";

$result = $admin->ret($sql);
$row = $result->fetch(PDO::FETCH_ASSOC);

if ($row) {

    $_SESSION['admin_id'] = $row['admin_id'];

    echo "<script>
        alert('Admin login successful');
        window.location.href='../index.php';
    </script>";

} else {

    echo "<script>
        alert('Invalid credentials');
        window.location.href='../login.php';
    </script>";
}
