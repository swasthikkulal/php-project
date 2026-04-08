<?php
include "../config.php";
$main = new Main();
$main->notLogged('admin_id', 'login');

// Total Sales
$total_stmt = $admin->ret("SELECT SUM(amount) as total FROM payments WHERE status='success'");
$total = $total_stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Membership Sales
$mem_stmt = $admin->ret("SELECT SUM(amount) as total FROM payments WHERE entity_type='membership' AND status='success'");
$mem_total = $mem_stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Product Sales
$prod_stmt = $admin->ret("SELECT SUM(amount) as total FROM payments WHERE entity_type='product' AND status='success'");
$prod_total = $prod_stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Recent Transactions
$recent = $admin->ret("SELECT payments.*, users.name as user_name FROM payments JOIN users ON payments.user_id = users.id WHERE status='success' ORDER BY created_at DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Report - FlexFit Admin</title>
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
                <h1 class="page-title">Sales Report</h1>
                <p class="page-subtitle">Track revenue and transactions</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">
                        <span class="stat-label">Total Revenue</span>
                        <div class="stat-icon success">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                    </div>
                    <div class="stat-number">₹<?php echo number_format($total, 2); ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-header">
                        <span class="stat-label">Membership Sales</span>
                        <div class="stat-icon primary">
                            <i class="fas fa-id-card"></i>
                        </div>
                    </div>
                    <div class="stat-number">₹<?php echo number_format($mem_total, 2); ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-header">
                        <span class="stat-label">Product Sales</span>
                        <div class="stat-icon warning">
                            <i class="fas fa-box"></i>
                        </div>
                    </div>
                    <div class="stat-number">₹<?php echo number_format($prod_total, 2); ?></div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Last 10 Successful Transactions</h3>
                </div>
                <div class="card-body">
                    <div class="table-container">
                        <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>User</th>
                                <th>Type</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $recent->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo date('d M Y H:i', strtotime($row['created_at'])); ?></td>
                                <td><?php echo $row['user_name']; ?></td>
                                <td><?php echo ucfirst($row['entity_type']); ?></td>
                                <td>₹<?php echo $row['amount']; ?></td>
                            </tr>
                            <?php
endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php $main->getFoot(''); ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
