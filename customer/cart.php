<?php
include "../config.php";
$main = new Main();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - FlexFit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Text:ital,wght@0,400;0,600;0,700;1,400;1,600;1,700&family=Work+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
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

        /* Subtle Background Pattern */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(26, 54, 93, 0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(8, 145, 178, 0.02) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
            z-index: 0;
        }

        .navbar { 
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            padding: 1.5rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid var(--border-color);
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.05);
        }
        
        .navbar-brand { 
            color: var(--primary-navy) !important; 
            font-weight: 700; 
            font-size: 1rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: color 0.3s ease;
        }

        .navbar-brand:hover {
            color: var(--secondary-teal) !important;
        }
        
        .nav-link { 
            color: var(--warm-gray) !important; 
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem !important;
            font-size: 0.95rem;
            letter-spacing: 0.3px;
            position: relative;
        }
        
        .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: var(--secondary-teal);
            transition: width 0.3s;
        }

        .nav-link:hover::before {
            width: 70%;
        }

        .nav-link:hover {
            color: var(--primary-navy) !important;
        }

        /* Main Container */
        .main-container {
            padding: 5rem 0;
            position: relative;
            z-index: 1;
            min-height: calc(100vh - 100px);
        }

        /* Page Header */
        .page-header {
            margin-bottom: 3rem;
            animation: fadeInUp 0.8s ease-out;
        }

        .page-header h2 {
            font-size: 3rem;
            color: var(--dark-slate);
            margin-bottom: 0.5rem;
            letter-spacing: -1px;
            font-weight: 700;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .page-header p {
            color: var(--warm-gray);
            font-size: 1.1rem;
        }

        /* Cart Card */
        .cart-card {
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            margin-bottom: 2rem;
            animation: fadeInUp 0.6s ease-out;
        }

        .cart-card-header {
            background: linear-gradient(135deg, var(--light-gray) 0%, var(--white) 100%);
            padding: 1.5rem;
            border-bottom: 2px solid var(--border-color);
        }

        .cart-card-header h5 {
            margin: 0;
            color: var(--dark-slate);
            font-size: 1.3rem;
            font-weight: 700;
        }

        .cart-card-body {
            padding: 0;
        }

        /* Cart Table */
        .cart-table {
            width: 100%;
            margin: 0;
        }

        .cart-table thead {
            background: var(--light-gray);
        }

        .cart-table th {
            padding: 1.2rem 1.5rem;
            font-weight: 700;
            color: var(--dark-slate);
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            border-bottom: 2px solid var(--border-color);
        }

        .cart-table td {
            padding: 1.5rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--border-color);
        }

        .cart-table tbody tr {
            transition: all 0.3s ease;
        }

        .cart-table tbody tr:hover {
            background: var(--light-gray);
        }

        .cart-table tbody tr:last-child td {
            border-bottom: none;
        }

        .product-name {
            font-weight: 600;
            color: var(--dark-slate);
            font-size: 1rem;
        }

        .product-price {
            color: var(--secondary-teal);
            font-weight: 700;
            font-size: 1.1rem;
            font-family: 'Crimson Text', serif;
        }

        .product-quantity {
            background: var(--light-gray);
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-weight: 600;
            color: var(--dark-slate);
            display: inline-block;
        }

        .product-total {
            color: var(--primary-navy);
            font-weight: 700;
            font-size: 1.2rem;
            font-family: 'Crimson Text', serif;
        }

        .btn-remove {
            background: transparent;
            border: none;
            color: #ef4444;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            padding: 0.5rem;
        }

        .btn-remove:hover {
            color: #dc2626;
            transform: scale(1.2);
        }

        /* Order Summary Card */
        .summary-card {
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 100px;
            animation: fadeInUp 0.8s ease-out;
        }

        .summary-header {
            background: linear-gradient(135deg, var(--primary-navy) 0%, var(--dark-slate) 100%);
            padding: 1.5rem;
            border-radius: 12px 12px 0 0;
        }

        .summary-header h5 {
            margin: 0;
            color: var(--white);
            font-size: 1.3rem;
            font-weight: 700;
        }

        .summary-body {
            padding: 2rem;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 1rem 0;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.95rem;
            color: var(--warm-gray);
        }

        .summary-row:last-child {
            border-bottom: none;
            padding-top: 1.5rem;
            margin-top: 0.5rem;
            border-top: 2px solid var(--border-color);
        }

        .summary-row.total {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark-slate);
        }

        .summary-row.total span:last-child {
            color: var(--secondary-teal);
            font-family: 'Crimson Text', serif;
        }

        .btn-checkout {
            width: 100%;
            padding: 1.2rem;
            background: linear-gradient(135deg, var(--secondary-teal), var(--primary-navy));
            border: none;
            border-radius: 8px;
            color: var(--white);
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1.5rem;
        }

        .btn-checkout:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(8, 145, 178, 0.4);
        }

        /* Empty Cart State */
        .empty-cart {
            text-align: center;
            padding: 5rem 2rem;
            animation: fadeInUp 0.8s ease-out;
        }

        .empty-icon {
            font-size: 6rem;
            color: var(--border-color);
            margin-bottom: 2rem;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .empty-cart h3 {
            font-size: 2rem;
            color: var(--dark-slate);
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .empty-cart p {
            font-size: 1.1rem;
            color: var(--warm-gray);
            margin-bottom: 2rem;
        }

        .btn-continue {
            background: var(--primary-navy);
            color: var(--white);
            padding: 1rem 2.5rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            text-transform: uppercase;
        }

        .btn-continue:hover {
            background: var(--secondary-teal);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(8, 145, 178, 0.3);
        }

        /* Continue Shopping Link */
        .continue-shopping {
            margin-top: 2rem;
            text-align: center;
        }

        .continue-shopping a {
            color: var(--secondary-teal);
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .continue-shopping a:hover {
            color: var(--accent-gold);
            gap: 0.8rem;
        }

        @media (max-width: 768px) {
            .page-header h2 {
                font-size: 2rem;
            }

            .cart-table {
                display: block;
                overflow-x: auto;
            }

            .summary-card {
                position: relative;
                top: 0;
                margin-top: 2rem;
            }
        }
    </style>
</head>
<body>

<?php include "components/navbar.php"; ?>

<div class="main-container">
    <div class="container">
        <div class="page-header">
            <h2>Shopping Cart</h2>
            <p>Review your items before checkout</p>
        </div>
        
        <div class="row">
            <div class="col-lg-8">
                <div class="cart-card">
                    <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
                        <div class="cart-card-header">
                            <h5><i class="fas fa-shopping-cart"></i> Cart Items (<?php echo count($_SESSION['cart']); ?>)</h5>
                        </div>
                        <div class="cart-card-body">
                            <table class="cart-table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
    $grand_total = 0;
    foreach ($_SESSION['cart'] as $item):
        $total = $item['price'] * $item['quantity'];
        $grand_total += $total;
?>
                                    <tr>
                                        <td>
                                            <div class="product-name"><?php echo htmlspecialchars($item['name']); ?></div>
                                        </td>
                                        <td>
                                            <div class="product-price">₹<?php echo number_format($item['price'], 2); ?></div>
                                        </td>
                                        <td>
                                            <span class="product-quantity"><?php echo $item['quantity']; ?></span>
                                        </td>
                                        <td>
                                            <div class="product-total">₹<?php echo number_format($total, 2); ?></div>
                                        </td>
                                        <td>
                                            <a href="controller/order_product.php?remove=<?php echo $item['product_id']; ?>" class="btn-remove" title="Remove item">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php
    endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="continue-shopping">
                            <a href="products.php">
                                <i class="fas fa-arrow-left"></i>
                                Continue Shopping
                            </a>
                        </div>
                    <?php
else: ?>
                        <div class="empty-cart">
                            <div class="empty-icon">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <h3>Your Cart is Empty</h3>
                            <p>Looks like you haven't added any items to your cart yet.</p>
                            <a href="products.php" class="btn-continue">Browse Products</a>
                        </div>
                    <?php
endif; ?>
                </div>
            </div>
            
            <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
            <div class="col-lg-4">
                <div class="summary-card">
                    <div class="summary-header">
                        <h5><i class="fas fa-receipt"></i> Order Summary</h5>
                    </div>
                    <div class="summary-body">
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span>₹<?php echo number_format($grand_total, 2); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Shipping</span>
                            <span>Free</span>
                        </div>
                        <div class="summary-row">
                            <span>Tax</span>
                            <span>₹0.00</span>
                        </div>
                        <div class="summary-row total">
                            <span>Total</span>
                            <span>₹<?php echo number_format($grand_total, 2); ?></span>
                        </div>
                        
                        <a href="checkout.php" class="btn-checkout text-decoration-none text-center d-block">
                            <i class="fas fa-lock"></i> Proceed to Checkout
                        </a>
                        
                        <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color); text-align: center;">
                            <small style="color: var(--warm-gray);">
                                <i class="fas fa-shield-alt"></i> Secure Checkout
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            <?php
endif; ?>
        </div>
    </div>
</div>

<?php include "components/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Confirm before removing item
    document.querySelectorAll('.btn-remove').forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to remove this item from your cart?')) {
                e.preventDefault();
            }
        });
    });

    // Smooth entrance animation
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.cart-card, .summary-card');
        cards.forEach((card, index) => {
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });
</script>

</body>
</html>
