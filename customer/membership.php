<?php
include "../config.php";
$main = new Main();
$plans = $admin->ret("SELECT * FROM membership");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membership Plans - FlexFit</title>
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
            background: var(--white);
            font-family: 'Work Sans', sans-serif;
            overflow-x: hidden;
            color: var(--dark-slate);
        }

        h1, h2, h3, h4 {
            font-family: 'Crimson Text', serif;
            font-weight: 600;
        }
        
        /* Animated Background */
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
        
        .scroll-indicator {
            position: fixed;
            top: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-navy), var(--secondary-teal), var(--accent-gold));
            z-index: 9999;
            transition: width 0.1s;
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

        /* Enhanced Hero Section */
        .hero-section {
            min-height: 75vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, var(--primary-navy) 0%, var(--dark-slate) 100%);
        }

        /* Animated Floating Elements */
        .floating-icon {
            position: absolute;
            font-size: 3rem;
            opacity: 0.1;
            animation: float 20s infinite ease-in-out;
        }

        .icon-1 { top: 15%; left: 10%; animation-delay: 0s; color: var(--secondary-teal); }
        .icon-2 { top: 60%; left: 15%; animation-delay: 2s; color: var(--accent-gold); }
        .icon-3 { top: 25%; right: 15%; animation-delay: 4s; color: var(--secondary-teal); }
        .icon-4 { bottom: 20%; right: 20%; animation-delay: 6s; color: var(--accent-gold); }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            25% { transform: translateY(-30px) rotate(10deg); }
            50% { transform: translateY(-20px) rotate(-10deg); }
            75% { transform: translateY(-40px) rotate(5deg); }
        }

        .hero-content {
            padding: 6rem 0;
            text-align: center;
            position: relative;
            z-index: 1;
        }
        
        .hero-content h1 {
            font-size: 5rem;
            font-weight: 700;
            margin-bottom: 2rem;
            letter-spacing: -2px;
            line-height: 1;
            color: var(--white);
            animation: fadeInUp 1s ease-out;
        }

        .hero-content h1 span {
            background: linear-gradient(135deg, var(--secondary-teal), var(--accent-gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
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
        
        .hero-content p {
            font-size: 1.3rem;
            font-weight: 400;
            margin-bottom: 3rem;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.8;
            color: rgba(255, 255, 255, 0.9);
            animation: fadeInUp 1s ease-out 0.2s backwards;
        }

        .hero-cta {
            background: var(--secondary-teal);
            color: var(--white);
            padding: 1.2rem 3rem;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            font-size: 1rem;
            letter-spacing: 0.5px;
            animation: fadeInUp 1s ease-out 0.4s backwards;
        }

        .hero-cta:hover {
            background: var(--accent-gold);
            color: var(--white);
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(217, 119, 6, 0.4);
        }

        /* Animated Stats Section */
        .stats-section {
            padding: 5rem 0;
            background: var(--white);
            position: relative;
        }

        .stat-card {
            text-align: center;
            padding: 2rem 1rem;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        .stat-card:nth-child(4) { animation-delay: 0.4s; }

        .stat-icon {
            font-size: 3rem;
            color: var(--secondary-teal);
            margin-bottom: 1rem;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: var(--primary-navy);
            font-family: 'Crimson Text', serif;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1rem;
            color: var(--warm-gray);
            font-weight: 500;
        }

        /* Enhanced Plans Section */
        .plans-section {
            padding: 7rem 0;
            background: var(--light-gray);
            position: relative;
        }

        .section-header {
            text-align: center;
            margin-bottom: 5rem;
        }

        .section-header h2 {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--dark-slate);
            letter-spacing: -2px;
        }

        .section-header p {
            font-size: 1.3rem;
            color: var(--warm-gray);
            font-weight: 400;
        }

        .plan-card {
            background: var(--white);
            border: 2px solid var(--border-color);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1);
            height: 100%;
            display: flex;
            flex-direction: column;
            position: relative;
            opacity: 0;
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .plan-card:nth-child(1) { animation-delay: 0.1s; }
        .plan-card:nth-child(2) { animation-delay: 0.3s; }
        .plan-card:nth-child(3) { animation-delay: 0.5s; }
        
        .plan-card:hover { 
            border-color: var(--secondary-teal);
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 30px 60px rgba(8, 145, 178, 0.2);
        }

        .plan-card.popular {
            border: 3px solid var(--secondary-teal);
            box-shadow: 0 15px 40px rgba(8, 145, 178, 0.15);
            transform: scale(1.05);
        }

        .plan-card.popular:hover {
            transform: translateY(-15px) scale(1.07);
        }

        .plan-img-wrapper {
            position: relative;
            width: 100%;
            height: 220px;
            overflow: hidden;
            background: linear-gradient(135deg, var(--light-gray) 0%, #e0e7ee 100%);
        }
        
        .plan-img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover;
            transition: transform 0.8s ease;
        }
        
        .plan-card:hover .plan-img {
            transform: scale(1.15) rotate(2deg);
        }

        .plan-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, var(--secondary-teal), var(--primary-navy));
            color: var(--white);
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            z-index: 2;
            box-shadow: 0 4px 15px rgba(8, 145, 178, 0.4);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.08); }
        }

        .plan-body {
            padding: 2rem 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .plan-name {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--dark-slate);
            margin-bottom: 0.8rem;
            font-family: 'Crimson Text', serif;
        }

        .plan-description {
            color: var(--warm-gray);
            line-height: 1.7;
            font-size: 1rem;
            margin-bottom: 1.5rem;
            font-weight: 400;
            flex-grow: 1;
        }

        .plan-price-section {
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: var(--light-gray);
            border-radius: 12px;
            text-align: center;
        }

        .plan-price {
            font-size: 3rem;
            color: var(--secondary-teal);
            font-weight: 700;
            line-height: 1;
            margin-bottom: 0.5rem;
            font-family: 'Crimson Text', serif;
            transition: all 0.3s ease;
        }

        .plan-card:hover .plan-price {
            transform: scale(1.1);
        }

        .plan-duration {
            font-size: 1rem;
            color: var(--warm-gray);
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        .plan-features {
            margin-bottom: 2rem;
            text-align: left;
        }

        .plan-features ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .plan-features li {
            padding: 0.9rem 0;
            color: var(--dark-slate);
            font-size: 1rem;
            font-weight: 500;
            border-bottom: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .plan-card:hover .plan-features li {
            padding-left: 12px;
            color: var(--primary-navy);
        }

        .plan-features li:last-child {
            border-bottom: none;
        }

        .plan-features li i {
            margin-right: 15px;
            color: var(--secondary-teal);
            font-size: 1rem;
            transition: transform 0.3s ease;
        }

        .plan-card:hover .plan-features li i {
            transform: scale(1.2);
        }

        .btn-select-plan {
            background: linear-gradient(135deg, var(--primary-navy), var(--secondary-teal));
            color: var(--white);
            border: none;
            padding: 1.2rem 2rem;
            border-radius: 8px;
            font-weight: 700;
            transition: all 0.4s ease;
            letter-spacing: 1px;
            font-size: 1rem;
            text-transform: uppercase;
            position: relative;
            overflow: hidden;
        }

        .btn-select-plan::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.6s;
        }

        .btn-select-plan:hover::before {
            left: 100%;
        }
        
        .btn-select-plan:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(8, 145, 178, 0.4);
        }

        /* Comparison Table */
        .comparison-section {
            padding: 7rem 0;
            background: var(--white);
        }

        .comparison-table {
            background: var(--white);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
        }

        .comparison-table table {
            width: 100%;
            margin: 0;
        }

        .comparison-table th {
            background: var(--primary-navy);
            color: var(--white);
            padding: 1.5rem;
            font-weight: 600;
            text-align: center;
            font-size: 1.1rem;
        }

        .comparison-table td {
            padding: 1.2rem;
            text-align: center;
            border-bottom: 1px solid var(--border-color);
            font-size: 1rem;
        }

        .comparison-table tr:hover {
            background: var(--light-gray);
        }

        .check-icon {
            color: var(--secondary-teal);
            font-size: 1.3rem;
        }

        .cross-icon {
            color: var(--warm-gray);
            font-size: 1.3rem;
            opacity: 0.3;
        }

        /* Enhanced Benefits Section */
        .benefits-section {
            padding: 7rem 0;
            background: linear-gradient(135deg, var(--light-gray) 0%, var(--white) 100%);
        }

        .benefit-item {
            margin-bottom: 5rem;
            padding-left: 140px;
            position: relative;
            opacity: 0;
            transform: translateX(-30px);
            transition: all 0.6s ease;
        }

        .benefit-item.visible {
            opacity: 1;
            transform: translateX(0);
        }

        .benefit-item:last-child {
            margin-bottom: 0;
        }

        .benefit-num {
            position: absolute;
            left: 0;
            top: -10px;
            font-size: 6rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--secondary-teal), var(--accent-gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            opacity: 0.15;
            font-family: 'Crimson Text', serif;
            line-height: 1;
            transition: all 0.3s ease;
        }

        .benefit-item:hover .benefit-num {
            opacity: 0.4;
            transform: scale(1.15);
        }

        .benefit-item h3 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: var(--primary-navy);
        }

        .benefit-item p {
            color: var(--warm-gray);
            line-height: 2;
            font-size: 1.15rem;
            font-weight: 400;
        }

        /* FAQ Section */
        .faq-section {
            padding: 7rem 0;
            background: var(--white);
        }

        .faq-item {
            background: var(--light-gray);
            border-radius: 12px;
            padding: 2rem;
            margin-bottom: 1.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .faq-item:hover {
            border-color: var(--secondary-teal);
            transform: translateX(10px);
        }

        .faq-question {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--primary-navy);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .faq-answer {
            color: var(--warm-gray);
            margin-top: 1rem;
            line-height: 1.8;
            display: none;
        }

        .faq-item.active .faq-answer {
            display: block;
        }

        /* Enhanced CTA */
        .cta-section {
            padding: 8rem 0;
            background: linear-gradient(135deg, var(--primary-navy) 0%, var(--dark-slate) 100%);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(8, 145, 178, 0.2) 0%, transparent 70%);
            top: -200px;
            right: -200px;
            animation: float 15s infinite ease-in-out;
        }

        .cta-section::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(217, 119, 6, 0.2) 0%, transparent 70%);
            bottom: -150px;
            left: -150px;
            animation: float 20s infinite ease-in-out reverse;
        }

        .cta-content {
            position: relative;
            z-index: 1;
        }

        .cta-content h2 {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 2rem;
            color: var(--white);
            letter-spacing: -2px;
        }

        .cta-content p {
            font-size: 1.4rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 3rem;
            font-weight: 400;
        }

        .cta-button {
            background: linear-gradient(135deg, var(--secondary-teal), var(--accent-gold));
            color: var(--white);
            padding: 1.5rem 4rem;
            border-radius: 10px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            transition: all 0.4s ease;
            font-size: 1.1rem;
            letter-spacing: 1px;
            box-shadow: 0 10px 40px rgba(8, 145, 178, 0.4);
        }

        .cta-button:hover {
            color: var(--white);
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 20px 60px rgba(217, 119, 6, 0.5);
        }

        .section-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--border-color), transparent);
            margin: 0;
        }

        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 3rem;
            }
            
            .section-header h2 {
                font-size: 2.5rem;
            }

            .plan-card.popular {
                transform: scale(1);
            }

            .benefit-item {
                padding-left: 90px;
            }

            .benefit-num {
                font-size: 4rem;
            }

            .cta-content h2 {
                font-size: 2.5rem;
            }
        }
    </style>
</head>
<body>

<div class="scroll-indicator" id="scrollIndicator"></div>

<?php include "components/navbar.php"; ?>

<!-- Enhanced Hero Section -->
<section class="hero-section">
    <i class="fas fa-dumbbell floating-icon icon-1"></i>
    <i class="fas fa-heartbeat floating-icon icon-2"></i>
    <i class="fas fa-trophy floating-icon icon-3"></i>
    <i class="fas fa-running floating-icon icon-4"></i>
    
    <div class="container">
        <div class="hero-content">
            <h1>Transform Your Life with <span>FlexFit</span></h1>
            <p>Join thousands of members who have achieved their fitness goals. Choose the perfect membership plan and start your transformation journey today.</p>
            <a href="#plans" class="hero-cta">Explore Membership Plans</a>
        </div>
    </div>
</section>

<!-- Animated Stats Section -->
<section class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="stat-card">
                    <i class="fas fa-users stat-icon"></i>
                    <div class="stat-number" data-target="5000">0</div>
                    <div class="stat-label">Active Members</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="stat-card">
                    <i class="fas fa-trophy stat-icon"></i>
                    <div class="stat-number" data-target="850">0</div>
                    <div class="stat-label">Success Stories</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="stat-card">
                    <i class="fas fa-calendar-check stat-icon"></i>
                    <div class="stat-number" data-target="15">0</div>
                    <div class="stat-label">Years Experience</div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="stat-card">
                    <i class="fas fa-star stat-icon"></i>
                    <div class="stat-number">4.9</div>
                    <div class="stat-label">Average Rating</div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="section-divider"></div>

<!-- Plans Section -->
<section class="plans-section" id="plans">
    <div class="container">
        <div class="section-header">
            <h2>Choose Your Plan</h2>
            <p>Flexible membership options designed to fit your lifestyle and goals</p>
        </div>
        <div class="row">
            <?php
$plan_count = 0;
while ($row = $plans->fetch(PDO::FETCH_ASSOC)):
    $plan_count++;
    $is_popular = $plan_count == 2;
?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="plan-card <?php echo $is_popular ? 'popular' : ''; ?>">
                    <?php if ($row['image']): ?>
                    <div class="plan-img-wrapper">
                        <img src="../img/<?php echo htmlspecialchars($row['image']); ?>" class="plan-img" alt="<?php echo htmlspecialchars($row['name']); ?>">
                        <?php if ($is_popular): ?>
                        <span class="plan-badge"><i class="fas fa-fire"></i> Most Popular</span>
                        <?php
        endif; ?>
                    </div>
                    <?php
    else: ?>
                    <div class="plan-img-wrapper">
                        <img src="https://via.placeholder.com/400x300/f8fafc/0891b2?text=<?php echo urlencode($row['name']); ?>" class="plan-img" alt="<?php echo htmlspecialchars($row['name']); ?>">
                        <?php if ($is_popular): ?>
                        <span class="plan-badge"><i class="fas fa-fire"></i> Most Popular</span>
                        <?php
        endif; ?>
                    </div>
                    <?php
    endif; ?>
                    <div class="plan-body">
                        <h3 class="plan-name"><?php echo htmlspecialchars($row['name']); ?></h3>
                        <p class="plan-description"><?php echo htmlspecialchars($row['description']); ?></p>
                        
                        <div class="plan-price-section">
                            <div class="plan-price">₹<?php echo number_format($row['price'], 0); ?></div>
                            <div class="plan-duration"><?php echo $row['duration']; ?> Days Membership</div>
                        </div>

                        <div class="plan-features">
                            <ul>
                                <li><i class="fas fa-check-circle"></i> Full Gym Access 24/7</li>
                                <li><i class="fas fa-check-circle"></i> Personal Training Sessions</li>
                                <li><i class="fas fa-check-circle"></i> Nutrition Consultation</li>
                                <li><i class="fas fa-check-circle"></i> Group Fitness Classes</li>
                                <li><i class="fas fa-check-circle"></i> Premium Locker Facilities</li>
                                <li><i class="fas fa-check-circle"></i> Mobile App Access</li>
                            </ul>
                        </div>

                        <form action="controller/apply_membership.php" method="POST">
                            <input type="hidden" name="membership_id" value="<?php echo $row['id']; ?>">
                            <input type="hidden" name="duration" value="<?php echo $row['duration']; ?>">
                            <input type="hidden" name="price" value="<?php echo $row['price']; ?>">
                            <button type="submit" name="apply_membership" class="btn btn-select-plan w-100">
                                Get Started
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php
endwhile; ?>
        </div>
    </div>
</section>

<div class="section-divider"></div>

<!-- Comparison Table -->
<section class="comparison-section">
    <div class="container">
        <div class="section-header">
            <h2>Compare Plans</h2>
            <p>Find the perfect membership that matches your needs</p>
        </div>
        <div class="comparison-table">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Features</th>
                        <th>Basic</th>
                        <th>Premium</th>
                        <th>Elite</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>24/7 Gym Access</strong></td>
                        <td><i class="fas fa-check-circle check-icon"></i></td>
                        <td><i class="fas fa-check-circle check-icon"></i></td>
                        <td><i class="fas fa-check-circle check-icon"></i></td>
                    </tr>
                    <tr>
                        <td><strong>Personal Trainer</strong></td>
                        <td><i class="fas fa-times-circle cross-icon"></i></td>
                        <td><i class="fas fa-check-circle check-icon"></i></td>
                        <td><i class="fas fa-check-circle check-icon"></i></td>
                    </tr>
                    <tr>
                        <td><strong>Nutrition Plan</strong></td>
                        <td><i class="fas fa-times-circle cross-icon"></i></td>
                        <td><i class="fas fa-check-circle check-icon"></i></td>
                        <td><i class="fas fa-check-circle check-icon"></i></td>
                    </tr>
                    <tr>
                        <td><strong>Group Classes</strong></td>
                        <td>3/week</td>
                        <td>Unlimited</td>
                        <td>Unlimited + VIP</td>
                    </tr>
                    <tr>
                        <td><strong>Locker Access</strong></td>
                        <td><i class="fas fa-check-circle check-icon"></i></td>
                        <td><i class="fas fa-check-circle check-icon"></i></td>
                        <td>Premium Locker</td>
                    </tr>
                    <tr>
                        <td><strong>Guest Pass</strong></td>
                        <td><i class="fas fa-times-circle cross-icon"></i></td>
                        <td>2/month</td>
                        <td>5/month</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<div class="section-divider"></div>

<!-- Benefits Section -->
<section class="benefits-section">
    <div class="container">
        <div class="section-header">
            <h2>Membership Benefits</h2>
            <p>Experience the FlexFit difference</p>
        </div>
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="benefit-item">
                    <div class="benefit-num">01</div>
                    <h3>World-Class Equipment</h3>
                    <p>Access to state-of-the-art fitness equipment from leading brands like Technogym, Life Fitness, and Hammer Strength. Our facilities feature the latest cardio machines, strength training equipment, and functional training zones designed for optimal performance.</p>
                </div>
                <div class="benefit-item">
                    <div class="benefit-num">02</div>
                    <h3>Expert Personal Training</h3>
                    <p>Work one-on-one with certified personal trainers who specialize in various disciplines including strength training, weight loss, athletic performance, and rehabilitation. Get personalized workout plans tailored to your unique goals and fitness level.</p>
                </div>
                <div class="benefit-item">
                    <div class="benefit-num">03</div>
                    <h3>24/7 Flexible Access</h3>
                    <p>Train whenever it fits your schedule with round-the-clock gym access. Whether you're an early morning warrior or a late-night lifter, our doors are always open to support your fitness journey on your terms.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="section-divider"></div>

<!-- FAQ Section -->
<section class="faq-section">
    <div class="container">
        <div class="section-header">
            <h2>Frequently Asked Questions</h2>
            <p>Everything you need to know about our memberships</p>
        </div>
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="faq-item" onclick="this.classList.toggle('active')">
                    <div class="faq-question">
                        Can I cancel my membership anytime?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Yes! All our membership plans are flexible and can be cancelled at any time with 30 days notice. No long-term commitments or cancellation fees.
                    </div>
                </div>
                <div class="faq-item" onclick="this.classList.toggle('active')">
                    <div class="faq-question">
                        Do you offer family memberships?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Absolutely! We offer special family packages with discounted rates for 2 or more family members. Contact our membership team for more details.
                    </div>
                </div>
                <div class="faq-item" onclick="this.classList.toggle('active')">
                    <div class="faq-question">
                        Can I freeze my membership temporarily?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        Yes, you can freeze your membership for up to 3 months per year for reasons such as travel, medical issues, or other commitments. A small administrative fee applies.
                    </div>
                </div>
                <div class="faq-item" onclick="this.classList.toggle('active')">
                    <div class="faq-question">
                        Are there any joining fees?
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        No hidden fees! The price you see is the price you pay. We occasionally run promotions with waived joining fees, so check our current offers.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="section-divider"></div>

<!-- Enhanced CTA -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Ready to Start Your Journey?</h2>
            <p>Join FlexFit today and transform your fitness goals into reality</p>
            <a href="#plans" class="cta-button">Choose Your Plan Now</a>
        </div>
    </div>
</section>

<?php include "components/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Scroll progress indicator
    window.addEventListener('scroll', function() {
        const scrollIndicator = document.getElementById('scrollIndicator');
        const windowHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scrolled = (window.scrollY / windowHeight) * 100;
        scrollIndicator.style.width = scrolled + '%';
    });

    // Animated Counter for Stats
    function animateCounter(element) {
        const target = parseInt(element.getAttribute('data-target'));
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;

        const updateCounter = () => {
            current += step;
            if (current < target) {
                element.textContent = Math.floor(current);
                requestAnimationFrame(updateCounter);
            } else {
                element.textContent = target;
            }
        };
        updateCounter();
    }

    // Intersection Observer for stats
    const statsObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const statNumbers = entry.target.querySelectorAll('.stat-number[data-target]');
                statNumbers.forEach(num => animateCounter(num));
                statsObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    document.querySelector('.stats-section') && statsObserver.observe(document.querySelector('.stats-section'));

    // Intersection Observer for benefit items
    const benefitItems = document.querySelectorAll('.benefit-item');
    const observerOptions = {
        threshold: 0.2,
        rootMargin: '0px 0px -100px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);

    benefitItems.forEach(item => {
        observer.observe(item);
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
</script>

</body>
</html>
