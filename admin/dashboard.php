<?php
include "../config.php";
$main = new Main();
$main->notLogged('admin_id', 'login');

// Fetch Stats
$users_stmt = $admin->ret("SELECT COUNT(*) as total FROM users");
$total_users = $users_stmt->fetch(PDO::FETCH_ASSOC)['total'];

$orders_stmt = $admin->ret("SELECT COUNT(*) as total FROM orders");
$total_orders = $orders_stmt->fetch(PDO::FETCH_ASSOC)['total'];

$sales_stmt = $admin->ret("SELECT SUM(total_amount) as total FROM orders WHERE payment_status = 'paid'");
$total_sales = $sales_stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

$active_mem_stmt = $admin->ret("SELECT COUNT(*) as total FROM user_membership WHERE status = 'active'");
$active_memberships = $active_mem_stmt->fetch(PDO::FETCH_ASSOC)['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - FlexFit Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/admin-dark.css">
</head>
<body>

<div class="wrapper">
    <?php $main->getSidebar(''); ?>

    <div id="content">
        <?php $main->getHead(''); ?>
        
        <div class="main-content">
            <div class="page-header">
                <h1 class="page-title">Dashboard Overview</h1>
                <p class="page-subtitle">Welcome back! Here's what's happening with your gym today.</p>
            </div>
            
            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">
                        <span class="stat-label">Total Users</span>
                        <div class="stat-icon primary">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <div class="stat-number"><?php echo $total_users; ?></div>
                    <div class="stat-footer">
                        <span class="stat-change positive">
                            <i class="fas fa-arrow-up"></i>
                            12%
                        </span>
                        <span class="stat-period">vs last month</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <span class="stat-label">Active Memberships</span>
                        <div class="stat-icon success">
                            <i class="fas fa-id-card"></i>
                        </div>
                    </div>
                    <div class="stat-number"><?php echo $active_memberships; ?></div>
                    <div class="stat-footer">
                        <span class="stat-change positive">
                            <i class="fas fa-arrow-up"></i>
                            8%
                        </span>
                        <span class="stat-period">vs last month</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <span class="stat-label">Total Orders</span>
                        <div class="stat-icon warning">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                    </div>
                    <div class="stat-number"><?php echo $total_orders; ?></div>
                    <div class="stat-footer">
                        <span class="stat-change positive">
                            <i class="fas fa-arrow-up"></i>
                            15%
                        </span>
                        <span class="stat-period">vs last month</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <span class="stat-label">Total Revenue</span>
                        <div class="stat-icon danger">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                    </div>
                    <div class="stat-number">₹<?php echo number_format($total_sales, 2); ?></div>
                    <div class="stat-footer">
                        <span class="stat-change positive">
                            <i class="fas fa-arrow-up"></i>
                            23%
                        </span>
                        <span class="stat-period">vs last month</span>
                    </div>
                </div>
            </div>

            <!-- Recent Activity & Quick Actions -->
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Recent Orders</h3>
                        </div>
                        <div class="card-body">
                            <div class="table-container">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Customer</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
$recent_orders = $admin->ret("SELECT orders.*, users.name as user_name FROM orders JOIN users ON orders.user_id = users.id ORDER BY orders.created_at DESC LIMIT 5");
while ($order = $recent_orders->fetch(PDO::FETCH_ASSOC)):
?>
                                        <tr>
                                            <td>#<?php echo str_pad($order['id'], 6, '0', STR_PAD_LEFT); ?></td>
                                            <td><?php echo htmlspecialchars($order['user_name']); ?></td>
                                            <td>₹<?php echo number_format($order['total_amount'], 2); ?></td>
                                            <td>
                                                <?php if ($order['payment_status'] == 'paid'): ?>
                                                    <span class="badge badge-success">Paid</span>
                                                <?php
    else: ?>
                                                    <span class="badge badge-warning">Unpaid</span>
                                                <?php
    endif; ?>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                        </tr>
                                        <?php
endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Quick Actions</h3>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-3">
                                <a href="manage_products.php" class="btn btn-primary">
                                    <i class="fas fa-plus"></i>
                                    Add New Product
                                </a>
                                <a href="manage_membership.php" class="btn btn-success">
                                    <i class="fas fa-id-card"></i>
                                    Add Membership
                                </a>
                                <a href="manage_users.php" class="btn btn-outline">
                                    <i class="fas fa-users"></i>
                                    View All Users
                                </a>
                                <a href="sales_report.php" class="btn btn-outline">
                                    <i class="fas fa-chart-line"></i>
                                    View Reports
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-header">
                            <h3 class="card-title">System Info</h3>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <small class="text-secondary">Database</small>
                                <div class="text-primary">Connected</div>
                            </div>
                            <div class="mb-3">
                                <small class="text-secondary">Server Status</small>
                                <div class="text-success">Online</div>
                            </div>
                            <div>
                                <small class="text-secondary">Last Backup</small>
                                <div class="text-primary"><?php echo date('M d, Y'); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
