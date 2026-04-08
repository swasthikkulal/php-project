<?php
include "../config.php";
$admin = new Admin();

$id = $_GET['id'];

$sql = "DELETE FROM memberships WHERE membership_id='$id'";

echo $admin->cud($sql, "Membership deleted successfully");
echo "<script>window.location.href='../admin/membership.php';</script>";
