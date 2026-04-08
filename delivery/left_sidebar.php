<!-- Modern Delivery Sidebar -->
<div id="sidebar">
    <div class="sidebar-header">
        <a href="dashboard.php" class="sidebar-brand">
            <i class="fas fa-truck"></i>
            <span>FlexFit Delivery</span>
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
            <li>
                <a href="manage_orders.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_orders.php' ? 'active' : ''; ?>">
                    <i class="fas fa-box"></i>
                    <span>My Deliveries</span>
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
