<?php
require_once '../config.php';
$delivery->notLogged('delivery', 'index');

$delivery_id = $_SESSION['delivery'];

if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $delivery->updateOrderStatus($order_id, $status);
}

// Check if a specific order ID is requested for highlighting or filtering (future use)
$order_id_filter = isset($_GET['id']) ? $_GET['id'] : null;

$orders = $delivery->getAssignedOrders($delivery_id);
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <title>My Deliveries - FlexFit</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/delivery-dark-v2.css">
    
    <style>
        .status-form {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }
        .form-select-custom {
            background-color: var(--bg-primary);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            border-radius: var(--radius-md);
            padding: 0.4rem 0.8rem;
            font-size: 0.875rem;
        }
        .form-select-custom:focus {
            border-color: var(--accent-primary);
            outline: none;
        }
        .highlight-row {
            border-left: 4px solid var(--accent-primary) !important;
            background: var(--surface-hover) !important;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <?php include 'left_sidebar.php'; ?>

        <div id="content">
            <?php include 'topbar.php'; ?>
            
            <div class="main-content">
                <div class="page-header">
                    <h1 class="page-title">My Deliveries</h1>
                    <p class="page-subtitle">Track and update your assigned delivery tasks.</p>
                </div>

                <?php $delivery->sessionMessage(); ?>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Assigned Orders</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-container">
                            <table class="table">
                                <thead>
                                    <tr>
                                       
                                        <th>Customer</th>
                                        <th>Delivery Address</th>
                                        <th>Status</th>
                                        <th class="text-center pe-4">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($order = $orders->fetch(PDO::FETCH_ASSOC)): ?>
                                    <tr class="<?php echo($order_id_filter == $order['id']) ? 'highlight-row' : ''; ?>">
                                       
                                        <td>
                                            <div class="fw-bold"><?php echo htmlspecialchars($order['customer_name']); ?></div>
                                            <div class="small text-muted"><?php echo htmlspecialchars($order['customer_phone']); ?></div>
                                        </td>
                                        <td><small><?php echo htmlspecialchars($order['customer_address']); ?></small></td>
                                        <td>
                                            <span class="badge <?php echo($order['delivery_status'] == 'delivered') ? 'bg-success' : 'bg-warning'; ?>">
                                                <?php echo ucfirst(str_replace('_', ' ', $order['delivery_status'])); ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <form action="" method="post" class="status-form justify-content-center">
                                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                <select name="status" class="form-select-custom">
                                                    <option value="pending" <?php if ($order['delivery_status'] == 'pending')
        echo 'selected'; ?>>Pending</option>
                                                    <option value="assigned" <?php if ($order['delivery_status'] == 'assigned')
        echo 'selected'; ?>>Assigned</option>
                                                    <option value="out_for_delivery" <?php if ($order['delivery_status'] == 'out_for_delivery')
        echo 'selected'; ?>>Out for Delivery</option>
                                                    <option value="delivered" <?php if ($order['delivery_status'] == 'delivered')
        echo 'selected'; ?>>Delivered</option>
                                                </select>
                                                <button type="submit" name="update_status" class="btn btn-sm btn-primary">Update</button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php
endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
