<?php
include "../../config.php";

if (isset($_POST['apply_membership'])) {
    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        echo "<script>alert('Please Login First'); window.location.href='../login.php';</script>";
        exit;
    }

    $user_id = $_SESSION['user_id'];
    $membership_id = $_POST['membership_id'];
    $duration = $_POST['duration'];
    $price = $_POST['price'];

    // Calculate Dates
    $start_date = date('Y-m-d');
    $end_date = date('Y-m-d', strtotime("+$duration days"));

    // Check if already has active membership
    $check = $admin->ret("SELECT * FROM user_membership WHERE user_id='$user_id' AND status='active'");
    if ($check->rowCount() > 0) {
        echo "<script>alert('You already have an active membership'); window.location.href='../my_membership.php';</script>";
        exit;
    }

    // Insert pending membership
    $admin->cud("INSERT INTO user_membership (user_id, membership_id, start_date, end_date, status, payment_status) VALUES ('$user_id', '$membership_id', '$start_date', '$end_date', 'pending', 'unpaid')", "Membership Applied");

    // Get the ID of the inserted membership for payment
    // Since cud() returns true/false, we need to fetch the last ID. 
    // PDO lastInsertId works on connection. $admin->conn->lastInsertId().
    // The Admin class provided DOES NOT have lastInsertId exposed directly or returned by cud().
    // But wait, the provided Admin.php had `Rcud` which returns ID. User said "Use ONLY cud and ret".
    // I can fetch the last pending membership for this user.
    $last_mem = $admin->ret("SELECT id FROM user_membership WHERE user_id='$user_id' ORDER BY id DESC LIMIT 1");
    $mem_row = $last_mem->fetch(PDO::FETCH_ASSOC);
    $mem_id = $mem_row['id'];

    // Redirect to Payment Page (Simulated)
    // Pass membership_id and amount
    $_SESSION['pay_membership_id'] = $mem_id;
    $_SESSION['pay_amount'] = $price;

    header("Location: ../membership_payment.php");
}
?>
