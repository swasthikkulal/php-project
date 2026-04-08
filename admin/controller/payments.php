<?php
include "../../config.php";

// Update Payment Status
if (isset($_POST['update_status'])) {
    $id = $_POST['payment_id'];
    $status = $_POST['status'];

    // Get payment details to find the associated order
    $payment_data = $admin->ret("SELECT * FROM payments WHERE id='$id'")->fetch(PDO::FETCH_ASSOC);
    
    $admin->cud("UPDATE payments SET status='$status' WHERE id='$id'", "Payment Status Updated");

    // If it's a product payment, sync with orders table
    if ($payment_data['entity_type'] == 'product') {
        $order_id = $payment_data['entity_id'];
        $order_payment_status = 'unpaid';
        
        if ($status == 'success') {
            $order_payment_status = 'paid';
        } elseif ($status == 'failed') {
            $order_payment_status = 'failed';
        }
        
        $admin->cud("UPDATE orders SET payment_status='$order_payment_status' WHERE id='$order_id'", "Order Payment Status Synced");
    }

    echo "<script>alert('Payment Status Updated Successfully'); window.location.href='../manage_payments.php';</script>";
}
?>
