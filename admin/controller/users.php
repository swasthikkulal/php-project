<?php
include "../../config.php";

// Delete User
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];

    // To delete a user, we must first delete all foreign key dependencies because there is no ON DELETE CASCADE

    // 1. Delete order items for this user's orders
    $admin->cud("DELETE FROM order_items WHERE order_id IN (SELECT id FROM orders WHERE user_id='$id')", "Order Items Deleted");

    // 2. Delete user's orders
    $admin->cud("DELETE FROM orders WHERE user_id='$id'", "Orders Deleted");

    // 3. Delete user's payments
    $admin->cud("DELETE FROM payments WHERE user_id='$id'", "Payments Deleted");

    // 4. Delete user memberships
    $admin->cud("DELETE FROM user_membership WHERE user_id='$id'", "User Memberships Deleted");

    // 5. Finally, delete the user
    $admin->cud("DELETE FROM users WHERE id='$id'", "User Deleted");

    echo "<script>alert('User Deleted Successfully'); window.location.href='../manage_users.php';</script>";
}
?>
