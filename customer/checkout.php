<?php
include "../config.php";
$main = new Main();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (empty($_SESSION['cart'])) {
    header("Location: products.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_query = $admin->ret("SELECT * FROM users WHERE id='$user_id'");
$user = $user_query->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - FlexFit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Text:wght@400;600;700&family=Work+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-navy: #1a365d;
            --secondary-teal: #0891b2;
            --accent-gold: #d97706;
            --dark-slate: #0f172a;
            --warm-gray: #475569;
            --light-gray: #f8fafc;
            --white: #ffffff;
            --border-color: #e2e8f0;
        }

        body {
            background: var(--light-gray);
            font-family: 'Work Sans', sans-serif;
            color: var(--dark-slate);
             min-height: 100vh;
        }

        h1, h2, h3, h4, h5 {
            font-family: 'Crimson Text', serif;
            font-weight: 600;
        }
        
         .navbar { 
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            padding: 1.5rem 0;
            border-bottom: 1px solid var(--border-color);
        }
        
        .navbar-brand { 
            color: var(--primary-navy) !important; 
            font-weight: 700; 
            font-size: 1rem;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .checkout-container {
            padding: 5rem 0;
            max-width: 900px;
            margin: 0 auto;
        }

        .checkout-card {
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            padding: 2.5rem;
        }

        .checkout-header {
            margin-bottom: 2rem;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 1rem;
        }

        .order-summary {
            background: var(--light-gray);
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.8rem;
            font-size: 0.95rem;
        }

        .summary-total {
            border-top: 1px solid var(--border-color);
            margin-top: 1rem;
            padding-top: 1rem;
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--primary-navy);
            display: flex;
            justify-content: space-between;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--dark-slate);
        }

        .form-control {
            padding: 0.8rem;
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }

        .btn-place-order {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, var(--secondary-teal), var(--primary-navy));
            border: none;
            border-radius: 8px;
            color: var(--white);
            font-weight: 700;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            margin-top: 1.5rem;
        }

        .btn-place-order:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(8, 145, 178, 0.4);
        }
        
        .back-link {
            display: inline-block;
            margin-bottom: 1.5rem;
            color: var(--warm-gray);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .back-link:hover {
            color: var(--primary-navy);
        }
    </style>
</head>
<body>

<?php include "components/navbar.php"; ?>

<div class="checkout-container">
    <div class="container">
        <a href="cart.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Cart</a>
        
        <div class="checkout-card">
            <div class="checkout-header">
                <h2>Checkout</h2>
                <p class="text-muted">Confirm your details to place order</p>
            </div>

            <div class="row">
                <div class="col-md-6 order-md-2">
                    <div class="order-summary">
                        <h4 class="mb-3">Order Summary</h4>
                        <?php
$grand_total = 0;
foreach ($_SESSION['cart'] as $item):
    $total = $item['price'] * $item['quantity'];
    $grand_total += $total;
?>
                        <div class="summary-item">
                            <span><?php echo htmlspecialchars($item['name']); ?> x <?php echo $item['quantity']; ?></span>
                            <span>₹<?php echo number_format($total, 2); ?></span>
                        </div>
                        <?php
endforeach; ?>
                        
                        <div class="summary-total">
                            <span>Total</span>
                            <span>₹<?php echo number_format($grand_total, 2); ?></span>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 order-md-1">
                    <form action="controller/order_product.php" method="POST">
                        <h4 class="mb-3">Shipping Details</h4>
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" readonly style="background-color: #f8fafc;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" readonly style="background-color: #f8fafc;">
                        </div>
                         <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" readonly style="background-color: #f8fafc;">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Shipping Address</label>
                            <textarea name="address" class="form-control" rows="4" required placeholder="Enter complete delivery address"><?php echo htmlspecialchars($user['address']); ?></textarea>
                            <div class="form-text text-muted">You can update the delivery address for this order here.</div>
                        </div>

                        <button type="submit" name="place_order_address" class="btn-place-order">
                            Confirm & Pay <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "components/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
