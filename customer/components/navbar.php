<nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand" href="products.php">
          <img src="../img/flexfit_logo.png" alt="FlexFit" style="height: 45px;">
      </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link active" href="products.php">products</a></li>
                <li class="nav-item"><a class="nav-link" href="membership.php">memberships</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="my_membership.php">my account</a></li>
                    <li class="nav-item"><a class="nav-link" href="order_history.php">orders</a></li>
                    <li class="nav-item"><a class="nav-link btn-cta ms-2" href="../admin/logout.php?user=true">logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="login.php">login</a></li>
                    <li class="nav-item"><a class="nav-link btn-cta ms-2" href="register.php">get started</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
