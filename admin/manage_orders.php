<?php
include "../config.php";
$main = new Main();
$main->notLogged('admin_id', 'login');

$orders = $admin->ret("SELECT orders.*, users.name as user_name, users.phone as user_phone, users.address as user_address, delivery_person.name as delivery_name FROM orders JOIN users ON orders.user_id = users.id LEFT JOIN delivery_person ON orders.delivery_person_id = delivery_person.id ORDER BY orders.created_at DESC");
$delivery_persons_list = $admin->ret("SELECT id, name FROM delivery_person WHERE status='active'");
$dp_data = [];
while ($dp = $delivery_persons_list->fetch(PDO::FETCH_ASSOC)) {
    $dp_data[] = $dp;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - FlexFit Admin</title>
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
                <h1 class="page-title">Manage Orders</h1>
                <p class="page-subtitle">View and manage customer orders</p>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive table-container">
                        <table class="table">
                        <thead class="table-dark">
                            <tr>
                                <th>User</th>
                                <th>Address</th>
                                <th>Total</th>
                                <th>Payment</th>
                               
                                <th>Delivery Info</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
$ordersData = [];
while ($row = $orders->fetch(PDO::FETCH_ASSOC)) {
    $ordersData[] = $row;
}
?>
                            <?php foreach ($ordersData as $row): ?>
                            <tr>

                                <td>
                                    <?php echo $row['user_name']; ?><br>
                                    <small class="text-muted"><?php echo $row['user_phone']; ?></small>
                                </td>
                                <td>
                                    <small><?php echo $row['address'] ?? ''; ?></small>
                                </td>
                                <td>₹<?php echo $row['total_amount']; ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $row['payment_status'] == 'paid' ? 'success' : 'warning'; ?>">
                                        <?php echo ucfirst($row['payment_status']); ?>
                                    </span>
                                </td>
                              
                                <td>
                                    <?php if ($row['delivery_name']): ?>
                                        <small class="d-block"><strong><?php echo $row['delivery_name']; ?></strong></small>
                                        <span class="badge border text-info" style="font-size: 0.7rem;">
                                            <?php echo ucfirst($row['delivery_status']); ?>
                                        </span>
                                    <?php
    else: ?>
                                        <span class="text-muted small">Not Assigned</span>
                                    <?php
    endif; ?>
                                </td>
                                <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                                <td style="white-space: nowrap;">
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $row['id']; ?>">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <?php if (!$row['delivery_name']): ?>
                                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#statusModal<?php echo $row['id']; ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <?php
    endif; ?>
                                    <a href="controller/orders.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php
endforeach; ?>
                        </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Modals rendered outside the table to prevent HTML validity and layout rendering issues -->
            <?php foreach ($ordersData as $row): ?>
            <!-- Status Modal -->
            <div class="modal fade" id="statusModal<?php echo $row['id']; ?>" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="controller/orders.php" method="POST">
                            <div class="modal-header">
                                <h5 class="modal-title">Update Order Status</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                <div class="mb-3">
                                    <label class="form-label">Assign Delivery Person</label>
                                    <select name="delivery_person_id" class="form-select">
                                        <option value="">-- Select --</option>
                                        <?php foreach ($dp_data as $dp): ?>
                                            <option value="<?php echo $dp['id']; ?>" <?php echo($row['delivery_person_id'] == $dp['id']) ? 'selected' : ''; ?>><?php echo $dp['name']; ?></option>
                                        <?php
    endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" name="update_status" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- View Modal -->
            <div class="modal fade" id="viewModal<?php echo $row['id']; ?>" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Order Details #<?php echo $row['id']; ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p><strong>User:</strong> <?php echo $row['user_name']; ?></p>
                            <p><strong>Shipping Address:</strong> <?php echo $row['address'] ?? ''; ?></p>
                            <hr>
                            <h6 class="mb-3">Items:</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Qty</th>
                                            <th>Price</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
    $oid = $row['id'];
    $items = $admin->ret("SELECT order_items.*, products.name FROM order_items JOIN products ON order_items.product_id = products.id WHERE order_id='$oid'");
    while ($item = $items->fetch(PDO::FETCH_ASSOC)):
?>
                                        <tr>
                                            <td><?php echo $item['name']; ?></td>
                                            <td><?php echo $item['quantity']; ?></td>
                                            <td>₹<?php echo $item['price']; ?></td>
                                            <td>₹<?php echo $item['price'] * $item['quantity']; ?></td>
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
            <?php
endforeach; ?>
            
        </div>
        <?php $main->getFoot(''); ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
