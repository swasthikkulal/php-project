<!-- Modern Dark Sidebar -->
<div id="sidebar">
    <div class="sidebar-header">
        <a href="dashboard.php" class="sidebar-brand">
            <i class="fas fa-dumbbell"></i>
            <span>FlexFit</span>
        </a>
    </div>
    
    <div class="sidebar-menu">
        <div class="menu-section-title">Main</div>
        <ul>
            <li>
                <a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="fas fa-th-large"></i>
                    <span>Dashboard</span>
                </a>
            </li>
        </ul>
        
        <div class="menu-section-title">Management</div>
        <ul>
            <li>
                <a href="manage_membership.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_membership.php' ? 'active' : ''; ?>">
                    <i class="fas fa-id-card"></i>
                    <span>Memberships</span>
                </a>
            </li>
            <li>
                <a href="manage_category.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_category.php' ? 'active' : ''; ?>">
                    <i class="fas fa-layer-group"></i>
                    <span>Categories</span>
                </a>
            </li>
            <li>
                <a href="manage_products.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_products.php' ? 'active' : ''; ?>">
                    <i class="fas fa-box"></i>
                    <span>Products</span>
                </a>
            </li>
            <li>
                <a href="manage_users.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_users.php' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i>
                    <span>Users</span>
                </a>
            </li>
            <li>
                <a href="manage_delivery_persons.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_delivery_persons.php' ? 'active' : ''; ?>">
                    <i class="fas fa-truck"></i>
                    <span>Delivery Personnel</span>
                </a>
            </li>
            <li>
                <a href="manage_orders.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_orders.php' ? 'active' : ''; ?>">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Orders</span>
                </a>
            </li>
            <li>
                <a href="manage_payments.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_payments.php' ? 'active' : ''; ?>">
                    <i class="fas fa-credit-card"></i>
                    <span>Payments</span>
                </a>
            </li>
        </ul>
        
        <div class="menu-section-title">Reports</div>
        <ul>
            <li>
                <a href="sales_report.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'sales_report.php' ? 'active' : ''; ?>">
                    <i class="fas fa-chart-line"></i>
                    <span>Sales Report</span>
                </a>
            </li>
        </ul>
        
        <div class="menu-section-title">Account</div>
        <ul>
            <li>
                <a href="logout.php">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>
</div>
