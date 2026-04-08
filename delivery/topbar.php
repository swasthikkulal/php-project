<!-- Modern Delivery Topbar -->
<div class="topbar">
    <div class="topbar-left">
        <button type="button" id="sidebarCollapse" class="topbar-toggle">
            <i class="fas fa-bars"></i>
        </button>
    </div>
    
    <div class="topbar-right">
        <div class="topbar-user">
            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['delivery_name']); ?>&background=00A3FF&color=fff" alt="User">
            <div class="topbar-user-info">
                <div class="topbar-user-name"><?php echo $_SESSION['delivery_name']; ?></div>
                <div class="topbar-user-role">Delivery Partner</div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('sidebarCollapse').addEventListener('click', function () {
        document.getElementById('sidebar').classList.toggle('active');
        document.getElementById('content').classList.toggle('active');
    });
</script>
