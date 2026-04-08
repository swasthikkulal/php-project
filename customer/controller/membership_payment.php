<?php
include "../../config.php";

if (isset($_POST['pay_membership'])) {
    $user_id = $_SESSION['user_id'];
    $mem_id = $_POST['membership_id']; // This is user_membership id
    $amount = $_POST['amount'];
    $card_number = $_POST['card_number'];
    $cvv = $_POST['cvv'];

    // Simulate Payment
    // Insert into payments table
    $transaction_id = "TXN" . rand(10000, 99999);

    $admin->cud("INSERT INTO payments (user_id, entity_id, entity_type, amount, payment_method, transaction_id, status) VALUES ('$user_id', '$mem_id', 'membership', '$amount', 'Card', '$transaction_id', 'success')", "Payment Recorded");

    // Activate Membership
    $admin->cud("UPDATE user_membership SET status='active', payment_status='paid' WHERE id='$mem_id'", "Membership Activated");

    echo "<script>alert('Payment Successful! Membership Activated.'); window.location.href='../my_membership.php';</script>";

    unset($_SESSION['pay_membership_id']);
    unset($_SESSION['pay_amount']);
}
?>
