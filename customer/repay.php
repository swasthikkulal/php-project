<?php
include "../config.php";
$main = new Main();
$main->notLogged('user_id', 'login');

if (isset($_GET['id'])) {
    $order_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];
    
    // Verify order belongs to user and is unpaid
    $order_query = $admin->ret("SELECT * FROM orders WHERE id='$order_id' AND user_id='$user_id'");
    $order = $order_query->fetch(PDO::FETCH_ASSOC);
    
    if ($order && $order['payment_status'] == 'unpaid' && $order['order_status'] != 'cancelled') {
        $_SESSION['pay_order_id'] = $order['id'];
        $_SESSION['pay_order_amount'] = $order['total_amount'];
        header("Location: payment.php");
        exit;
    }
}

header("Location: order_history.php");
exit;
?>
