<?php
include "../../config.php";

// Update Order Status
if (isset($_POST['update_status'])) {
    $id = $_POST['order_id'];
    $delivery_person_id = $_POST['delivery_person_id'] != "" ? $_POST['delivery_person_id'] : "NULL";

    $delivery_status_sql = "";
    if ($delivery_person_id != "NULL") {
        $delivery_status_sql = ", delivery_status='assigned'";
    }

    $admin->cud("UPDATE orders SET delivery_person_id=$delivery_person_id $delivery_status_sql WHERE id='$id'", "Order Assignment Updated");
    echo "<script>alert('Order Assignment Updated Successfully'); window.location.href='../manage_orders.php';</script>";
}

// Delete Order (Optional)
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $admin->cud("DELETE FROM order_items WHERE order_id='$id'", "Order Items Deleted");
    $admin->cud("DELETE FROM orders WHERE id='$id'", "Order Deleted");
    echo "<script>alert('Order Deleted Successfully'); window.location.href='../manage_orders.php';</script>";
}
?>
