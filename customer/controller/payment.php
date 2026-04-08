<?php
include "../../config.php";

if (isset($_POST['pay_order'])) {
    $user_id = $_SESSION['user_id'];
    $order_id = $_POST['order_id'];
    $amount = $_POST['amount'];

    // Simulate Payment
    $transaction_id = "TXN" . rand(10000, 99999);

    $admin->cud("INSERT INTO payments (user_id, entity_id, entity_type, amount, payment_method, transaction_id, status) VALUES ('$user_id', '$order_id', 'product', '$amount', 'Card', '$transaction_id', 'success')", "Payment Recorded");

    // Update Order Status
    $admin->cud("UPDATE orders SET payment_status='paid' WHERE id='$order_id'", "Order Paid");

    echo "<script>alert('Payment Successful! Order Placed.'); window.location.href='../order_history.php';</script>";

    unset($_SESSION['pay_order_id']);
    unset($_SESSION['pay_order_amount']);
}
?>
