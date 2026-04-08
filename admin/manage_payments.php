<?php
include "../config.php";
$main = new Main();
$main->notLogged('admin_id', 'login');

$payments = $admin->ret("SELECT payments.*, users.name as user_name FROM payments JOIN users ON payments.user_id = users.id ORDER BY payments.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Payments - FlexFit Admin</title>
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
                <h1 class="page-title">Manage Payments</h1>
                <p class="page-subtitle">Track and manage all payment transactions</p>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <div class="table-container">
                        <table class="table">
                        <thead class="table-dark">
                            <tr>

                                <th>User</th>
                                <th>Amount</th>
                                <th>Type</th>
                                <th>Method</th>
                                <th>Transaction ID</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $payments->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>

                                <td><?php echo $row['user_name']; ?></td>
                                <td>₹<?php echo $row['amount']; ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $row['entity_type'] == 'membership' ? 'primary' : 'info'; ?>">
                                        <?php echo ucfirst($row['entity_type']); ?>
                                    </span>
                                </td>
                                <td><?php echo $row['payment_method']; ?></td>
                                <td><?php echo $row['transaction_id']; ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $row['status'] == 'success' ? 'success' : ($row['status'] == 'failed' ? 'danger' : 'warning'); ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['id']; ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal<?php echo $row['id']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="controller/payments.php" method="POST">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Update Payment Status</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <input type="hidden" name="payment_id" value="<?php echo $row['id']; ?>">
                                                <label>Status</label>
                                                <select name="status" class="form-select">
                                                    <option value="pending" <?php echo $row['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                    <option value="success" <?php echo $row['status'] == 'success' ? 'selected' : ''; ?>>Success</option>
                                                    <option value="failed" <?php echo $row['status'] == 'failed' ? 'selected' : ''; ?>>Failed</option>
                                                </select>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" name="update_status" class="btn btn-primary">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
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
