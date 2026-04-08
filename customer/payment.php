<?php
include "../config.php";
$main = new Main();
$main->notLogged('user_id', 'login');

if (!isset($_SESSION['pay_order_id'])) {
    header("Location: products.php");
    exit;
}

$amount = $_SESSION['pay_order_amount'];
$order_id = $_SESSION['pay_order_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - FlexFit</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .payment-card {
            background: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            max-width: 500px;
            width: 100%;
        }
    </style>
</head>
<body>

<div class="payment-card">
    <h3 class="text-center mb-4">Secure Checkout</h3>
    <div class="alert alert-info text-center">
        Order Total: <strong>₹<?php echo number_format($amount, 2); ?></strong>
    </div>
    
    <form action="controller/payment.php" method="POST">
        <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
        <input type="hidden" name="amount" value="<?php echo $amount; ?>">
        
        <div class="mb-3">
            <label>Card Number</label>
            <input type="text" name="card_number" class="form-control" placeholder="0000 0000 0000 0000" required maxlength="16">
        </div>
        <div class="row">
            <div class="col-6 mb-3">
                <label>Expiry Date</label>
                <input type="text" name="expiry" class="form-control" placeholder="MM/YY" required>
            </div>
            <div class="col-6 mb-3">
                <label>CVV</label>
                <input type="password" name="cvv" class="form-control" placeholder="123" required maxlength="3">
            </div>
        </div>
        <button type="submit" name="pay_order" class="btn btn-success w-100 btn-lg">Pay Now</button>
        <a href="cart.php" class="btn btn-link w-100 mt-2 text-secondary">Cancel</a>
    </form>
</div>

</body>
</html>
