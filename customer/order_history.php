<?php
include "../config.php";
$main = new Main();
$main->notLogged('user_id', 'login');

$user_id = $_SESSION['user_id'];
$orders = $admin->ret("SELECT * FROM orders WHERE user_id='$user_id' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History - FlexFit</title>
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
            overflow-x: hidden;
            color: var(--dark-slate);
            min-height: 100vh;
        }

        h1, h2, h3, h4 {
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
            animation: gridScroll 30s linear infinite;
        }

        @keyframes gridScroll {
            0% { transform: translate(0, 0); }
            100% { transform: translate(60px, 60px); }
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

        .nav-link:hover::before, .nav-link.active::before {
            width: 70%;
        }

        .nav-link:hover {
            color: var(--primary-navy) !important;
        }
        
        .btn-cta {
            background: var(--primary-navy);
            border: none;
            color: var(--white) !important;
            font-weight: 600;
            padding: 0.7rem 1.8rem;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }

        .btn-cta:hover {
            background: var(--secondary-teal);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(8, 145, 178, 0.3);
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
            margin-bottom: 4rem;
            text-align: center;
            animation: fadeInUp 0.8s ease-out;
        }

        .page-header h1 {
            font-size: 3.5rem;
            color: var(--dark-slate);
            margin-bottom: 1rem;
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
            font-size: 1.2rem;
            font-weight: 400;
        }

        /* Order Card */
        .order-card {
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            margin-bottom: 2rem;
            overflow: hidden;
            transition: all 0.4s ease;
            opacity: 0;
            animation: fadeInUp 0.6s ease-out forwards;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        }

        .order-card:nth-child(1) { animation-delay: 0.1s; }
        .order-card:nth-child(2) { animation-delay: 0.2s; }
        .order-card:nth-child(3) { animation-delay: 0.3s; }
        .order-card:nth-child(4) { animation-delay: 0.4s; }

        .order-card:hover {
            border-color: var(--secondary-teal);
            box-shadow: 0 15px 40px rgba(8, 145, 178, 0.12);
            transform: translateY(-5px);
        }

        /* Order Header */
        .order-header {
            background: linear-gradient(135deg, var(--primary-navy) 0%, var(--dark-slate) 100%);
            padding: 2rem 2.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .order-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 30% 50%, rgba(8, 145, 178, 0.15) 0%, transparent 60%);
        }

        .order-info {
            display: flex;
            align-items: center;
            gap: 2rem;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
        }

        .order-number {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--white);
            font-family: 'Crimson Text', serif;
        }

        .order-date {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1rem;
            font-weight: 400;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .order-date i {
            color: var(--secondary-teal);
        }

        .order-badges {
            display: flex;
            gap: 0.8rem;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
        }

        /* Status Badges */
        .status-badge {
            padding: 0.6rem 1.2rem;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .badge-paid {
            background: var(--secondary-teal);
            color: var(--white);
        }

        .badge-pending {
            background: var(--accent-gold);
            color: var(--white);
        }

        .badge-shipped {
            background: var(--primary-navy);
            color: var(--white);
        }

        .badge-delivered {
            background: #16a34a;
            color: var(--white);
        }

        .badge-cancelled {
            background: var(--warm-gray);
            color: var(--white);
        }

        /* Order Body */
        .order-body {
            padding: 2.5rem;
        }

        /* Items Table */
        .items-table {
            margin-bottom: 2rem;
        }

        .item-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 2rem;
            padding: 1.5rem 1rem;
            border-bottom: 1px solid var(--border-color);
            align-items: center;
            transition: all 0.3s ease;
        }

        .item-row:hover {
            background: var(--light-gray);
            padding-left: 1.5rem;
            border-radius: 8px;
        }

        .item-row:last-child {
            border-bottom: none;
        }

        .item-name {
            font-weight: 600;
            color: var(--dark-slate);
            font-size: 1rem;
        }

        .item-quantity {
            color: var(--warm-gray);
            font-size: 0.95rem;
            font-weight: 500;
            text-align: center;
        }

        .item-quantity span {
            background: var(--light-gray);
            padding: 0.4rem 1rem;
            border-radius: 6px;
            display: inline-block;
        }

        .item-price {
            font-weight: 700;
            color: var(--secondary-teal);
            text-align: right;
            font-size: 1.1rem;
            font-family: 'Crimson Text', serif;
        }

        /* Order Total */
        .order-total {
            padding-top: 2rem;
            margin-top: 1rem;
            border-top: 2px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--light-gray);
            padding: 2rem;
            border-radius: 8px;
        }

        .total-label {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--dark-slate);
            font-family: 'Crimson Text', serif;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .total-amount {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--secondary-teal);
            font-family: 'Crimson Text', serif;
        }

        /* Tracking Timeline */
        .tracking-timeline {
            margin-top: 2.5rem;
            padding: 2rem;
            background: var(--light-gray);
            border-radius: 12px;
            border: 1px solid var(--border-color);
        }

        .timeline-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--primary-navy);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 2rem;
        }

        .timeline-steps {
            display: flex;
            justify-content: space-between;
            position: relative;
        }

        .timeline-steps::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 10%;
            right: 10%;
            height: 2px;
            background: var(--border-color);
            z-index: 0;
        }

        .timeline-step {
            text-align: center;
            flex: 1;
            position: relative;
            z-index: 1;
        }

        .step-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--white);
            border: 3px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.1rem;
            color: var(--warm-gray);
            transition: all 0.3s ease;
        }

        .timeline-step.active .step-icon {
            background: var(--secondary-teal);
            border-color: var(--secondary-teal);
            color: var(--white);
            box-shadow: 0 4px 15px rgba(8, 145, 178, 0.3);
            transform: scale(1.1);
        }

        .step-label {
            font-size: 0.85rem;
            color: var(--warm-gray);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .timeline-step.active .step-label {
            color: var(--primary-navy);
            font-weight: 700;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 6rem 2rem;
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--border-color);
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

        .empty-state h2 {
            font-size: 2.5rem;
            color: var(--dark-slate);
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .empty-state p {
            font-size: 1.2rem;
            color: var(--warm-gray);
            margin-bottom: 2.5rem;
            line-height: 1.8;
        }

        .btn-shop {
            background: var(--primary-navy);
            color: var(--white);
            padding: 1.2rem 3rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            letter-spacing: 0.5px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            text-transform: uppercase;
        }

        .btn-shop:hover {
            background: var(--secondary-teal);
            color: var(--white);
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(8, 145, 178, 0.3);
        }

        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 2.5rem;
            }

            .order-header {
                flex-direction: column;
                align-items: flex-start;
                padding: 1.5rem;
            }

            .order-info {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.8rem;
            }

            .item-row {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .item-quantity,
            .item-price {
                text-align: left;
            }

            .order-total {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .timeline-steps {
                flex-direction: column;
                gap: 2rem;
            }

            .timeline-steps::before {
                display: none;
            }

            .timeline-step {
                display: flex;
                align-items: center;
                text-align: left;
                gap: 1.5rem;
            }

            .step-icon {
                margin: 0;
            }
        }
    </style>
</head>
<body>

<?php include "components/navbar.php"; ?>

<div class="main-container">
    <div class="container">
        <div class="page-header">
            <h1>Order History</h1>
            <p>Track and manage all your purchases</p>
        </div>

        <?php
$order_count = 0;
$has_orders = false;
while ($row = $orders->fetch(PDO::FETCH_ASSOC)):
    $has_orders = true;
    $order_count++;
?>
        <div class="order-card">
            <div class="order-header">
                <div class="order-info">
                    <div class="order-number">Order #<?php echo str_pad($row['id'], 6, '0', STR_PAD_LEFT); ?></div>
                    <div class="order-date">
                        <i class="fas fa-calendar-alt"></i>
                        <?php echo date('F d, Y - g:i A', strtotime($row['created_at'])); ?>
                    </div>
                </div>
                <div class="order-badges">
                    <span class="status-badge badge-<?php echo $row['payment_status'] == 'paid' ? 'paid' : 'pending'; ?>">
                        <i class="fas fa-<?php echo $row['payment_status'] == 'paid' ? 'check-circle' : 'clock'; ?>"></i>
                        <?php echo $row['payment_status'] == 'paid' ? 'Paid' : 'Pending Payment'; ?>
                    </span>
                    <?php
    $status_class = 'pending';
    $status_icon = 'clock';
    switch ($row['order_status']) {
        case 'shipped':
            $status_class = 'shipped';
            $status_icon = 'truck';
            break;
        case 'delivered':
            $status_class = 'delivered';
            $status_icon = 'check-circle';
            break;
        case 'cancelled':
            $status_class = 'cancelled';
            $status_icon = 'times-circle';
            break;
    }
?>
                    <span class="status-badge badge-<?php echo $status_class; ?>">
                        <i class="fas fa-<?php echo $status_icon; ?>"></i>
                        <?php echo ucwords(str_replace('_', ' ', $row['order_status'])); ?>
                    </span>
                    <?php if ($row['payment_status'] == 'unpaid' && $row['order_status'] != 'cancelled'): ?>
                    <a href="repay.php?id=<?php echo $row['id']; ?>" class="btn-cta ms-lg-3" style="padding: 0.6rem 1.2rem; font-size: 0.8rem; text-decoration: none;">
                        <i class="fas fa-credit-card"></i> Pay Now
                    </a>
                    <?php
    endif; ?>
                </div>
            </div>

            <div class="order-body">
                <div class="items-table">
                    <?php
    $oid = $row['id'];
    $items_query = $admin->ret("SELECT order_items.*, products.name FROM order_items JOIN products ON order_items.product_id = products.id WHERE order_id='$oid'");
    while ($item = $items_query->fetch(PDO::FETCH_ASSOC)):
?>
                    <div class="item-row">
                        <div class="item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                        <div class="item-quantity"><span>Qty: <?php echo $item['quantity']; ?></span></div>
                        <div class="item-price">₹<?php echo number_format($item['price'], 2); ?></div>
                    </div>
                    <?php
    endwhile; ?>
                </div>

                <div class="order-total">
                    <div class="total-label">Total Amount</div>
                    <div class="total-amount">₹<?php echo number_format($row['total_amount'], 2); ?></div>
                </div>

                <?php if ($row['order_status'] != 'cancelled'): ?>
                <div class="tracking-timeline">
                    <div class="timeline-title"><i class="fas fa-shipping-fast"></i> Order Tracking</div>
                    <div class="timeline-steps">
                        <div class="timeline-step active">
                            <div class="step-icon"><i class="fas fa-receipt"></i></div>
                            <div class="step-label">Ordered</div>
                        </div>
                        <div class="timeline-step <?php echo in_array($row['order_status'], ['shipped', 'delivered']) ? 'active' : ''; ?>">
                            <div class="step-icon"><i class="fas fa-box"></i></div>
                            <div class="step-label">Shipped</div>
                        </div>
                        <div class="timeline-step <?php echo $row['order_status'] == 'delivered' ? 'active' : ''; ?>">
                            <div class="step-icon"><i class="fas fa-home"></i></div>
                            <div class="step-label">Delivered</div>
                        </div>
                    </div>
                </div>
                <?php
    endif; ?>
            </div>
        </div>
        <?php
endwhile; ?>

        <?php if (!$has_orders): ?>
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-shopping-bag"></i>
            </div>
            <h2>No Orders Yet</h2>
            <p>You haven't placed any orders. Start shopping and discover our premium products to see your order history here.</p>
            <a href="products.php" class="btn-shop">Browse Products</a>
        </div>
        <?php
endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Add smooth entrance animation for cards
    document.addEventListener('DOMContentLoaded', function() {
        const orderCards = document.querySelectorAll('.order-card');
        orderCards.forEach((card, index) => {
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });
</script>
</body>
</html>
