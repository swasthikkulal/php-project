<?php
include "../../config.php";
$admin = new Admin();

$title = $_POST['title'];
$duration = $_POST['duration'];
$price = $_POST['price'];
$description = $_POST['description'];

$sql = "INSERT INTO memberships (title, duration, price, description)
        VALUES ('$title', '$duration', '$price', '$description')";

echo $admin->cud($sql, "Membership added successfully");
echo "<script>window.location.href='../admin/membership.php';</script>";
