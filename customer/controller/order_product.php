<?php
include "../../config.php";

// Add to Cart (Managed via Session, redirect back)
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Check if exists
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['product_id'] == $product_id) {
            $item['quantity'] += $quantity;
            $found = true;
            break;
        }
    }

    if (!$found) {
        $_SESSION['cart'][] = [
            'product_id' => $product_id,
            'name' => $name,
            'price' => $price,
            'quantity' => $quantity
        ];
    }

    echo "<script>alert('Added to Cart'); window.location.href='../products.php';</script>";
}

// Remove from Cart
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['product_id'] == $id) {
            unset($_SESSION['cart'][$key]);
        }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']);
    header("Location: ../cart.php");
}

// Checkout with Address
if (isset($_POST['place_order_address'])) {
    if (!isset($_SESSION['user_id'])) {
        echo "<script>alert('Please Login to Checkout'); window.location.href='../login.php';</script>";
        exit;
    }

    if (empty($_SESSION['cart'])) {
        echo "<script>alert('Cart is empty'); window.location.href='../products.php';</script>";
        exit;
    }

    $user_id = $_SESSION['user_id'];
    $address = $_POST['address'];
    $total_amount = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total_amount += $item['price'] * $item['quantity'];
    }

    // Create Order with Address
    $order_id = $admin->Rcud("INSERT INTO orders (user_id, total_amount, payment_status, order_status, address) VALUES ('$user_id', '$total_amount', 'unpaid', 'pending', '$address')");

    if (!$order_id) {
        echo "<script>alert('Failed to create order. Please try again.'); window.location.href='../checkout.php';</script>";
        exit;
    }

    // Insert Order Items
    foreach ($_SESSION['cart'] as $item) {
        $pid = $item['product_id'];
        $qty = $item['quantity'];
        $price = $item['price'];
        $admin->cud("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ('$order_id', '$pid', '$qty', '$price')", "Item Added");

        // Update Stock
        $admin->cud("UPDATE products SET stock = stock - $qty WHERE id='$pid'", "Stock Updated");
    }

    // Clear Cart
    unset($_SESSION['cart']);

    // Redirect to Payment
    $_SESSION['pay_order_id'] = $order_id;
    $_SESSION['pay_order_amount'] = $total_amount;

    header("Location: ../payment.php");
}
?>
