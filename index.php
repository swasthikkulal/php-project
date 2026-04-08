<?php
include "config.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlexFit - Elevate Your Fitness Journey</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Frameworks -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --bg-primary: #050505;
            --bg-secondary: #0a0a0a;
            --surface: #111111;
            --accent-primary: #10b981;
            --accent-secondary: #059669;
            --text-primary: #ffffff;
            --text-secondary: #a1a1aa;
            --border-color: rgba(255, 255, 255, 0.08);
            --glass-bg: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.05);
            --shadow-xl: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            --accent-gradient: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            padding: 1.25rem 0;
            background: rgba(5, 5, 5, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-color);
            transition: all 0.3s ease;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--text-primary) !important;
            display: flex;
            align-items: center;
            gap: 12px;
            letter-spacing: -0.5px;
        }

        .navbar-brand i {
            color: var(--accent-primary);
            font-size: 1.75rem;
        }

        .nav-link {
            color: var(--text-secondary) !important;
            font-weight: 500;
            margin: 0 1rem;
            transition: color 0.3s ease;
            font-size: 0.95rem;
        }

        .nav-link:hover {
            color: var(--accent-primary) !important;
        }

        .btn-nav-login {
            color: var(--text-primary);
            font-weight: 600;
            padding: 0.6rem 1.5rem;
            transition: opacity 0.3s;
        }

        .btn-nav-join {
            background: var(--accent-gradient);
            color: white;
            font-weight: 700;
            padding: 0.75rem 2rem;
            border-radius: 100px;
            border: none;
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.2);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-nav-join:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(16, 185, 129, 0.3);
            color: white;
        }

        /* Hero */
        .hero {
            position: relative;
            padding: 180px 0 120px;
            background: radial-gradient(circle at 80% 20%, rgba(16, 185, 129, 0.1) 0%, transparent 40%),
                        radial-gradient(circle at 10% 80%, rgba(16, 185, 129, 0.05) 0%, transparent 40%);
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            padding: 8px 16px;
            border-radius: 100px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--accent-primary);
            margin-bottom: 24px;
            backdrop-filter: blur(4px);
        }

        .hero h1 {
            font-size: 4.5rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 24px;
            letter-spacing: -2px;
        }

        .hero h1 span {
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero p {
            font-size: 1.15rem;
            color: var(--text-secondary);
            max-width: 540px;
            margin-bottom: 40px;
        }

        .hero-image-wrapper {
            position: relative;
            z-index: 1;
        }

        .hero-image {
            border-radius: 32px;
            width: 100%;
            height: auto;
            box-shadow: var(--shadow-xl);
            border: 1px solid var(--border-color);
            position: relative;
            z-index: 2;
        }

        .hero-image-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 120%;
            height: 120%;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.2) 0%, transparent 70%);
            z-index: 1;
            pointer-events: none;
        }

        /* Bento Features */
        .features {
            padding: 100px 0;
            background: var(--bg-secondary);
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-tag {
            font-weight: 700;
            color: var(--accent-primary);
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 0.8rem;
            margin-bottom: 12px;
            display: block;
        }

        .section-title {
            font-size: 2.75rem;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .bento-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 24px;
        }

        .bento-card {
            background: var(--surface);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            padding: 40px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            position: relative;
        }

        .bento-card:hover {
            border-color: rgba(16, 185, 129, 0.3);
            transform: translateY(-8px);
            background: rgba(255, 255, 255, 0.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .bento-card.large { grid-column: span 8; }
        .bento-card.small { grid-column: span 4; }

        .bento-icon {
            width: 56px;
            height: 56px;
            background: rgba(16, 185, 129, 0.1);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
            color: var(--accent-primary);
            font-size: 1.5rem;
        }

        .bento-card h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .bento-card p {
            color: var(--text-secondary);
            font-size: 0.95rem;
            margin-bottom: 0;
        }

        /* CTA */
        .final-cta {
            padding: 120px 0;
            background: var(--bg-primary);
            position: relative;
            text-align: center;
        }

        .cta-box {
            background: var(--surface);
            border: 1px solid var(--border-color);
            padding: 80px 40px;
            border-radius: 40px;
            position: relative;
            overflow: hidden;
        }

        .cta-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--accent-gradient);
        }

        .cta-box h2 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 24px;
            letter-spacing: -1.5px;
        }

        .cta-box p {
            color: var(--text-secondary);
            font-size: 1.15rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            margin-bottom: 40px;
        }

        .btn-final-cta {
            background: var(--accent-gradient);
            color: white;
            font-weight: 800;
            padding: 1.25rem 3.5rem;
            border-radius: 100px;
            font-size: 1.15rem;
            border: none;
            box-shadow: 0 20px 40px rgba(16, 185, 129, 0.2);
            transition: all 0.3s ease;
        }

        .btn-final-cta:hover {
            transform: scale(1.05);
            box-shadow: 0 30px 60px rgba(16, 185, 129, 0.3);
            color: white;
        }

        /* Admin link */
        .admin-quick-link {
            position: fixed;
            bottom: 30px;
            right: 30px;
            height: 48px;
            width: 48px;
            background: var(--surface);
            border: 1px solid var(--border-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            transition: all 0.3s;
            text-decoration: none;
            z-index: 100;
            backdrop-filter: blur(8px);
        }

        .admin-quick-link:hover {
            background: var(--accent-primary);
            color: white;
            border-color: var(--accent-primary);
            transform: rotate(15deg);
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .hero h1 { font-size: 3.5rem; }
        }

        @media (max-width: 991px) {
            .bento-card.large, .bento-card.small { grid-column: span 12; }
            .hero { text-align: center; }
            .hero p { margin-left: auto; margin-right: auto; }
            .hero-image-wrapper { margin-top: 60px; }
        }

        @media (max-width: 768px) {
            .hero h1 { font-size: 2.75rem; letter-spacing: -1px; }
            .cta-box h2 { font-size: 2.25rem; }
            .section-title { font-size: 2rem; }
        }
    </style>
</head>
<body>

    <!-- Redesigned Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-dumbbell"></i>
                <span>FlexFit</span>
            </a>
            <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#features">Experience</a></li>
                    <li class="nav-item"><a class="nav-link" href="customer/products.php">Store</a></li>
                    <li class="nav-item"><a class="nav-link" href="customer/membership.php">Membership</a></li>
                    <li class="nav-item">
                        <a href="customer/login.php" class="btn btn-nav-login">Sign In</a>
                    </li>
                    <li class="nav-item">
                        <a href="customer/register.php" class="btn btn-nav-join ms-lg-3">Get Started</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Cinematic Hero -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-badge">
                        <i class="fas fa-certificate"></i>
                        Voted #1 Premium Fitness Club 2026
                    </div>
                    <h1>Elevate Your <span>Fitness</span> Mastery.</h1>
                    <p>Experience the nexus of elite coaching, state-of-the-art facilities, and a curated wellness ecosystem designed for those who demand excellence.</p>
                    <div class="d-flex gap-3 flex-wrap justify-content-lg-start justify-content-center">
                        <a href="customer/register.php" class="btn btn-nav-join">Join the Elite</a>
                        <a href="customer/products.php" class="btn btn-outline-light btn-lg rounded-pill px-5 border-0" style="background: var(--glass-bg); backdrop-filter: blur(8px);">Explore Store</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image-wrapper">
                        <img src="img/hero_fitness.png" alt="Elite Fitness Experience" class="hero-image">
                        <div class="hero-image-glow"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bento Features -->
    <section id="features" class="features">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Elite Ecosystem</span>
                <h2 class="section-title">The FlexFit Standard</h2>
            </div>
            
            <div class="bento-grid">
                <div class="bento-card large">
                    <div class="bento-icon"><i class="fas fa-bolt"></i></div>
                    <h3>Precision Training</h3>
                    <p>Advanced biometric tracking and AI-driven workout insights integrated directly into your personal member portal. Knowledge is power, and we provide you with the data to master your results.</p>
                </div>
                
                <div class="bento-card small">
                    <div class="bento-icon"><i class="fas fa-store"></i></div>
                    <h3>Curated Shop</h3>
                    <p>Exclusive access to premium supplements and gear, delivered straight to your door with real-time tracking.</p>
                </div>
                
                <div class="bento-card small">
                    <div class="bento-icon"><i class="fas fa-user-shield"></i></div>
                    <h3>Elite Membership</h3>
                    <p>Tiered access levels providing priority bookings and personalized nutrition plans.</p>
                </div>
                
                <div class="bento-card large">
                    <div class="bento-icon"><i class="fas fa-clock"></i></div>
                    <h3>24/7 Access Ecosystem</h3>
                    <p>Total control of your fitness schedule. Managed through a seamless digital experience that connects our world-class facilities to your palm, anywhere in the world.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive CTA -->
    <section class="final-cta">
        <div class="container">
            <div class="cta-box">
                <span class="section-tag">Final Step</span>
                <h2>Claim Your Legacy.</h2>
                <p>Don't settle for average. Join a collective of high-achievers who understand that physical mastery is the foundation of a life well-lived.</p>
                <a href="customer/register.php" class="btn btn-final-cta">Start Your Journey</a>
            </div>
        </div>
    </section>

    <!-- Minimalist Footer -->
    <footer class="py-5 bg-black">
        <div class="container text-center">
            <div class="mb-4">
                <a class="navbar-brand justify-content-center" href="#">
                    <i class="fas fa-dumbbell"></i>
                    <span>FLEXFIT</span>
                </a>
            </div>
            <p class="text-secondary small">&copy; <?php echo date('Y'); ?> FLEXFIT PREMIUM. ALL RIGHTS RESERVED.</p>
        </div>
    </footer>

    <!-- Admin Quick Link -->
    <a href="admin/login.php" class="admin-quick-link" title="Admin Portal">
        <i class="fas fa-lock"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
