<?php
require_once '../config.php';
$delivery->notLogged('delivery', 'index');

$delivery_id = $_SESSION['delivery'];
$orders = $delivery->getAssignedOrders($delivery_id);
$total_assigned = $orders->rowCount();

// Calculate stats
$pending_delivery = 0;
$delivered_count = 0;
$all_orders = [];
while ($row = $orders->fetch(PDO::FETCH_ASSOC)) {
    $all_orders[] = $row;
    if ($row['delivery_status'] == 'delivered') {
        $delivered_count++;
    }
    else {
        $pending_delivery++;
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <title>Delivery Dashboard - FlexFit</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/delivery-dark-v2.css">
</head>
<body>
    <div class="wrapper">
        <?php include 'left_sidebar.php'; ?>

        <div id="content">
            <?php include 'topbar.php'; ?>
            
            <div class="main-content">
                <div class="page-header">
                    <h1 class="page-title">Dashboard Overview</h1>
                    <p class="page-subtitle">Welcome back! Manage your deliveries and tasks here.</p>
                </div>

                <?php $delivery->sessionMessage(); ?>

                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-label">Total Assigned</div>
                        <div class="stat-number"><?php echo $total_assigned; ?></div>
                        <div class="stat-icon text-primary"><i class="fas fa-truck"></i></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Pending Delivery</div>
                        <div class="stat-number"><?php echo $pending_delivery; ?></div>
                        <div class="stat-icon text-warning"><i class="fas fa-clock"></i></div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-label">Completed</div>
                        <div class="stat-number"><?php echo $delivered_count; ?></div>
                        <div class="stat-icon text-success"><i class="fas fa-check-circle"></i></div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Delivery Tasks</h3>
                        <a href="manage_orders.php" class="btn btn-outline-primary btn-sm">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-container">
                            <table class="table">
                                <thead>
                                    <tr>
                                      
                                        <th>Customer</th>
                                        <th>Address</th>
                                        <th>Status</th>
                                        <th class="text-end pe-4">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($all_orders)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">No delivery tasks assigned yet.</td>
                                    </tr>
                                    <?php
else: ?>
                                        <?php foreach (array_slice($all_orders, 0, 5) as $order): ?>
                                        <tr>
                                           
                                            <td>
                                                <div class="fw-bold"><?php echo htmlspecialchars($order['customer_name']); ?></div>
                                                <div class="small text-muted"><?php echo htmlspecialchars($order['customer_phone']); ?></div>
                                            </td>
                                            <td><small><?php echo htmlspecialchars($order['customer_address']); ?></small></td>
                                            <td>
                                                <span class="badge <?php
        echo($order['delivery_status'] == 'delivered') ? 'bg-success' : 'bg-warning';
?>">
                                                    <?php echo ucfirst($order['delivery_status']); ?>
                                                </span>
                                            </td>
                                            <td class="text-end pe-4">
                                                <a href="manage_orders.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">Manage</a>
                                            </td>
                                        </tr>
                                        <?php
    endforeach; ?>
                                    <?php
endif; ?>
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
