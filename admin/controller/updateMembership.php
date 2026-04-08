<?php
include "../config.php";
$admin = new Admin();

$id = $_POST['id'];
$title = $_POST['title'];
$duration = $_POST['duration'];
$price = $_POST['price'];
$description = $_POST['description'];

$sql = "UPDATE memberships SET
        title='$title',
        duration='$duration',
        price='$price',
        description='$description'
        WHERE membership_id='$id'";

echo $admin->cud($sql, "Membership updated successfully");
echo "<script>window.location.href='../admin/membership.php';</script>";
