<!-- Modern Dark Topbar -->
<div class="topbar">
    <div class="topbar-left">
        <button type="button" id="sidebarCollapse" class="topbar-toggle">
            <i class="fas fa-bars"></i>
        </button>
        
       
    </div>
    
    <div class="topbar-right">
      
        
        <div class="topbar-user">
            <img src="https://ui-avatars.com/api/?name=<?php echo isset($_SESSION['admin_name']) ? urlencode($_SESSION['admin_name']) : 'Admin'; ?>&background=6366f1&color=fff" alt="Admin">
            <div class="topbar-user-info">
                <div class="topbar-user-name"><?php echo isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'Admin'; ?></div>
                <div class="topbar-user-role">Administrator</div>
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
