<?php
include "../config.php";
$main = new Main();
$main->notLogged('user_id', 'login');

$user_id = $_SESSION['user_id'];
$my_mem_query = $admin->ret("SELECT um.*, m.name, m.description FROM user_membership um JOIN membership m ON um.membership_id = m.id WHERE um.user_id='$user_id' ORDER BY um.id DESC LIMIT 1");
$row = $my_mem_query->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Membership - FlexFit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Text:ital,wght@0,400;0,600;0,700;1,400;1,600;1,700&family=Work+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-navy: #1a365d;
            --secondary-teal: #0891b2;
            --accent-gold: #d97706;
            --dark-slate: #0f172a;
            --warm-gray: #475569;
            --light-gray: #f8fafc;
            --white: #ffffff;
            --border-color: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body { 
            background: var(--light-gray);
            font-family: 'Work Sans', sans-serif;
            overflow-x: hidden;
            color: var(--dark-slate);
            min-height: 100vh;
        }

        h1, h2, h3, h4 {
            font-family: 'Crimson Text', serif;
            font-weight: 600;
        }

        /* Subtle Background Pattern */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(26, 54, 93, 0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(8, 145, 178, 0.02) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
            z-index: 0;
            animation: gridScroll 30s linear infinite;
        }

        @keyframes gridScroll {
            0% { transform: translate(0, 0); }
            100% { transform: translate(60px, 60px); }
        }
        
        .navbar { 
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            padding: 1.5rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid var(--border-color);
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.05);
        }
        
        .navbar-brand { 
            color: var(--primary-navy) !important; 
            font-weight: 700; 
            font-size: 1rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: color 0.3s ease;
        }

        .navbar-brand:hover {
            color: var(--secondary-teal) !important;
        }
        
        .nav-link { 
            color: var(--warm-gray) !important; 
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem !important;
            font-size: 0.95rem;
            letter-spacing: 0.3px;
            position: relative;
        }
        
        .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: var(--secondary-teal);
            transition: width 0.3s;
        }

        .nav-link:hover::before, .nav-link.active::before {
            width: 70%;
        }

        .nav-link:hover {
            color: var(--primary-navy) !important;
        }
        
        .btn-cta {
            background: var(--primary-navy);
            border: none;
            color: var(--white) !important;
            font-weight: 600;
            padding: 0.7rem 1.8rem;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }

        .btn-cta:hover {
            background: var(--secondary-teal);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(8, 145, 178, 0.3);
        }

        /* Main Container */
        .main-container {
            min-height: calc(100vh - 100px);
            display: flex;
            align-items: center;
            padding: 5rem 0;
            position: relative;
            z-index: 1;
        }

        /* Page Header */
        .page-header {
            text-align: center;
            margin-bottom: 4rem;
            animation: fadeInUp 0.8s ease-out;
        }

        .page-header h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--dark-slate);
            letter-spacing: -1px;
        }

        .page-header p {
            font-size: 1.2rem;
            color: var(--warm-gray);
            font-weight: 400;
        }

        /* Membership Card */
        .membership-card {
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
            transition: all 0.5s ease;
            position: relative;
            animation: fadeInUp 1s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .membership-card:hover {
            box-shadow: 0 20px 60px rgba(8, 145, 178, 0.1);
        }

        /* Card Header */
        .card-header-custom {
            background: linear-gradient(135deg, var(--primary-navy) 0%, var(--dark-slate) 100%);
            padding: 3rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .card-header-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 50% 50%, rgba(8, 145, 178, 0.1) 0%, transparent 70%);
        }

        .card-header-custom h2 {
            font-size: 2.5rem;
            color: var(--white);
            margin-bottom: 0.5rem;
            letter-spacing: -1px;
            position: relative;
            z-index: 1;
        }

        .card-header-custom p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.1rem;
            margin: 0;
            font-weight: 400;
            position: relative;
            z-index: 1;
        }

        /* Card Body */
        .card-body-custom {
            padding: 3rem;
        }

        /* Status Section */
        .status-section {
            text-align: center;
            margin-bottom: 3rem;
            padding-bottom: 3rem;
            border-bottom: 2px solid var(--border-color);
        }

        .membership-name {
            font-size: 2.8rem;
            color: var(--dark-slate);
            margin-bottom: 1.5rem;
            font-family: 'Crimson Text', serif;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.8rem 2rem;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .status-active {
            background: var(--secondary-teal);
            color: var(--white);
            box-shadow: 0 4px 15px rgba(8, 145, 178, 0.3);
        }

        .status-inactive {
            background: var(--warm-gray);
            color: var(--white);
        }

        /* Details Grid */
        .details-grid {
            display: grid;
            gap: 0;
            margin-bottom: 2rem;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.8rem 1.5rem;
            border-bottom: 1px solid var(--border-color);
            transition: all 0.3s ease;
            opacity: 0;
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .detail-item:nth-child(1) { animation-delay: 0.1s; }
        .detail-item:nth-child(2) { animation-delay: 0.2s; }
        .detail-item:nth-child(3) { animation-delay: 0.3s; }
        .detail-item:nth-child(4) { animation-delay: 0.4s; }

        .detail-item:hover {
            background: var(--light-gray);
            padding-left: 2rem;
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 600;
            color: var(--dark-slate);
            font-size: 1rem;
            letter-spacing: 0.3px;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .detail-label i {
            color: var(--secondary-teal);
            font-size: 1.3rem;
            width: 24px;
            text-align: center;
        }

        .detail-value {
            font-weight: 600;
            color: var(--warm-gray);
            font-size: 1.05rem;
        }

        .detail-value.highlight {
            color: var(--secondary-teal);
            font-weight: 700;
        }

        /* Alert Box */
        .alert-custom {
            background: linear-gradient(135deg, var(--light-gray) 0%, var(--white) 100%);
            border: 2px solid var(--secondary-teal);
            border-left: 5px solid var(--secondary-teal);
            padding: 2rem;
            margin-top: 2rem;
            border-radius: 12px;
            animation: slideIn 0.6s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .alert-custom p {
            margin: 0;
            color: var(--dark-slate);
            font-size: 1rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .alert-custom i {
            color: var(--accent-gold);
            font-size: 1.5rem;
        }

        .alert-custom a {
            color: var(--secondary-teal);
            font-weight: 700;
            text-decoration: none;
            border-bottom: 2px solid var(--secondary-teal);
            transition: all 0.3s ease;
        }

        .alert-custom a:hover {
            color: var(--accent-gold);
            border-color: var(--accent-gold);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 5rem 2rem;
        }

        .empty-icon {
            font-size: 6rem;
            color: var(--border-color);
            margin-bottom: 2rem;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .empty-state h2 {
            font-size: 2.5rem;
            color: var(--dark-slate);
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .empty-state p {
            font-size: 1.2rem;
            color: var(--warm-gray);
            margin-bottom: 2.5rem;
            line-height: 1.8;
        }

        .btn-action {
            background: var(--primary-navy);
            color: var(--white);
            padding: 1.2rem 3rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            letter-spacing: 0.5px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            text-transform: uppercase;
        }

        .btn-action:hover {
            background: var(--secondary-teal);
            color: var(--white);
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(8, 145, 178, 0.3);
        }

        /* Progress Bar */
        .progress-section {
            margin-top: 3rem;
            padding: 2rem;
            background: var(--light-gray);
            border-radius: 12px;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            font-size: 1rem;
            font-weight: 600;
        }

        .progress-label-left {
            color: var(--dark-slate);
        }

        .progress-label-right {
            color: var(--secondary-teal);
            font-size: 1.2rem;
        }

        .progress-bar-custom {
            width: 100%;
            height: 12px;
            background: var(--white);
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary-navy), var(--secondary-teal));
            border-radius: 10px;
            transition: width 1.5s cubic-bezier(0.23, 1, 0.32, 1);
            position: relative;
            overflow: hidden;
        }

        .progress-fill::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        /* Info Cards */
        .info-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .info-card {
            background: var(--light-gray);
            padding: 1.5rem;
            border-radius: 12px;
            text-align: center;
            border: 2px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .info-card:hover {
            border-color: var(--secondary-teal);
            transform: translateY(-5px);
        }

        .info-card-icon {
            font-size: 2rem;
            color: var(--secondary-teal);
            margin-bottom: 0.8rem;
        }

        .info-card-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark-slate);
            margin-bottom: 0.3rem;
        }

        .info-card-label {
            font-size: 0.9rem;
            color: var(--warm-gray);
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 2.5rem;
            }

            .card-header-custom h2 {
                font-size: 2rem;
            }

            .membership-name {
                font-size: 2rem;
            }

            .detail-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.8rem;
            }

            .empty-state h2 {
                font-size: 2rem;
            }

            .info-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<?php include "components/navbar.php"; ?>

<div class="main-container">
    <div class="container">
        <div class="page-header">
            <h1>My Membership</h1>
            <p>Manage your FlexFit membership and track your progress</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="membership-card">
                    <?php if ($row): ?>
                        <div class="card-header-custom">
                            <h2><?php echo htmlspecialchars($row['name']); ?> Plan</h2>
                            <p><?php echo htmlspecialchars($row['description']); ?></p>
                        </div>
                        
                        <div class="card-body-custom">
                            <div class="status-section">
                                <h3 class="membership-name">Membership Status</h3>
                                <span class="status-badge <?php echo $row['status'] == 'active' ? 'status-active' : 'status-inactive'; ?>">
                                    <i class="fas fa-<?php echo $row['status'] == 'active' ? 'check-circle' : 'times-circle'; ?>"></i>
                                    <?php echo ucfirst($row['status']); ?>
                                </span>
                            </div>
                            
                            <div class="details-grid">
                                <div class="detail-item">
                                    <div class="detail-label">
                                        <i class="fas fa-calendar-check"></i>
                                        Start Date
                                    </div>
                                    <div class="detail-value"><?php echo date('F d, Y', strtotime($row['start_date'])); ?></div>
                                </div>

                                <div class="detail-item">
                                    <div class="detail-label">
                                        <i class="fas fa-calendar-times"></i>
                                        Expiry Date
                                    </div>
                                    <div class="detail-value highlight"><?php echo date('F d, Y', strtotime($row['end_date'])); ?></div>
                                </div>

                                <div class="detail-item">
                                    <div class="detail-label">
                                        <i class="fas fa-clock"></i>
                                        Total Duration
                                    </div>
                                    <div class="detail-value">
                                        <?php
    $start = new DateTime($row['start_date']);
    $end = new DateTime($row['end_date']);
    $diff = $start->diff($end);
    echo $diff->days . ' Days';
?>
                                    </div>
                                </div>

                                <div class="detail-item">
                                    <div class="detail-label">
                                        <i class="fas fa-credit-card"></i>
                                        Payment Status
                                    </div>
                                    <div class="detail-value"><?php echo ucfirst($row['payment_status']); ?></div>
                                </div>
                            </div>

                            <?php if ($row['status'] == 'active'): ?>
                                <?php
        $total_days = (new DateTime($row['start_date']))->diff(new DateTime($row['end_date']))->days;
        $used_days = (new DateTime($row['start_date']))->diff(new DateTime())->days;
        $remaining_days = max(0, $total_days - $used_days);
        $percentage = min(100, ($used_days / $total_days) * 100);
?>
                                
                                <div class="info-cards">
                                    <div class="info-card">
                                        <div class="info-card-icon">
                                            <i class="fas fa-hourglass-start"></i>
                                        </div>
                                        <div class="info-card-value"><?php echo $used_days; ?></div>
                                        <div class="info-card-label">Days Used</div>
                                    </div>
                                    <div class="info-card">
                                        <div class="info-card-icon">
                                            <i class="fas fa-hourglass-end"></i>
                                        </div>
                                        <div class="info-card-value"><?php echo $remaining_days; ?></div>
                                        <div class="info-card-label">Days Remaining</div>
                                    </div>
                                    <div class="info-card">
                                        <div class="info-card-icon">
                                            <i class="fas fa-percentage"></i>
                                        </div>
                                        <div class="info-card-value"><?php echo round($percentage); ?>%</div>
                                        <div class="info-card-label">Completed</div>
                                    </div>
                                </div>

                                <div class="progress-section">
                                    <div class="progress-label">
                                        <span class="progress-label-left">Membership Progress</span>
                                        <span class="progress-label-right"><?php echo round($percentage); ?>%</span>
                                    </div>
                                    <div class="progress-bar-custom">
                                        <div class="progress-fill" style="width: <?php echo $percentage; ?>%;"></div>
                                    </div>
                                </div>
                            <?php
    endif; ?>

                            <?php if ($row['status'] != 'active'): ?>
                                <div class="alert-custom">
                                    <p>
                                        <i class="fas fa-exclamation-triangle"></i>
                                        Your membership is currently inactive or has expired. <a href="membership.php">Renew your membership</a> to continue enjoying all premium benefits.
                                    </p>
                                </div>
                            <?php
    endif; ?>
                        </div>
                        
                    <?php
else: ?>
                        <div class="card-body-custom">
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <i class="fas fa-dumbbell"></i>
                                </div>
                                <h2>No Active Membership</h2>
                                <p>You haven't purchased a membership yet. Join FlexFit today and unlock access to premium fitness facilities, expert trainers, and exclusive benefits.</p>
                                <a href="membership.php" class="btn-action">Explore Membership Plans</a>
                            </div>
                        </div>
                    <?php
endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Smooth entrance animation
    document.addEventListener('DOMContentLoaded', function() {
        const card = document.querySelector('.membership-card');
        if (card) {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            
            setTimeout(() => {
                card.style.transition = 'all 0.8s cubic-bezier(0.23, 1, 0.32, 1)';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 100);
        }

        // Animate progress bar
        const progressFill = document.querySelector('.progress-fill');
        if (progressFill) {
            const targetWidth = progressFill.style.width;
            progressFill.style.width = '0';
            setTimeout(() => {
                progressFill.style.width = targetWidth;
            }, 500);
        }
    });
</script>
</body>
</html>
