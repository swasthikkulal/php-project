<?php
include "../config.php";
if (isset($_SESSION['user_id'])) {
    header("Location: products.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Registration - FlexFit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Crimson+Text:ital,wght@0,400;0,600;0,700;1,400;1,600;1,700&family=Work+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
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
            background: linear-gradient(135deg, var(--primary-navy) 0%, var(--dark-slate) 100%);
            font-family: 'Work Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
            padding: 1.5rem 0;
        }

        /* Animated Background Pattern */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
            z-index: 0;
            animation: gridScroll 30s linear infinite;
        }

        @keyframes gridScroll {
            0% {
                transform: translate(0, 0);
            }

            100% {
                transform: translate(60px, 60px);
            }
        }

        /* Floating Icons */
        .floating-icon {
            position: absolute;
            font-size: 3rem;
            opacity: 0.05;
            animation: float 20s infinite ease-in-out;
            color: var(--white);
        }

        .icon-1 {
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }

        .icon-2 {
            top: 70%;
            left: 15%;
            animation-delay: 3s;
        }

        .icon-3 {
            top: 20%;
            right: 15%;
            animation-delay: 6s;
        }

        .icon-4 {
            bottom: 15%;
            right: 20%;
            animation-delay: 9s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0) rotate(0deg);
            }

            25% {
                transform: translateY(-30px) rotate(10deg);
            }

            50% {
                transform: translateY(-20px) rotate(-10deg);
            }

            75% {
                transform: translateY(-40px) rotate(5deg);
            }
        }

        .register-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 550px;
            padding: 1.5rem;
        }

        /* Register Card - Reduced padding */
        .register-card {
            background: var(--white);
            border-radius: 16px;
            padding: 2rem 2.5rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: 1px solid var(--border-color);
            animation: fadeInUp 0.8s ease-out;
            position: relative;
            overflow: hidden;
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

        .register-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary-navy), var(--secondary-teal), var(--accent-gold));
        }

        /* Brand - Reduced margins */
        .register-brand {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .brand-logo {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-navy);
            font-family: 'Crimson Text', serif;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 0.3rem;
            display: block;
        }

        .brand-tagline {
            color: var(--warm-gray);
            font-size: 0.9rem;
            font-weight: 400;
        }

        .register-header {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .register-header h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--dark-slate);
            margin-bottom: 0.3rem;
            font-family: 'Crimson Text', serif;
        }

        .register-header p {
            color: var(--warm-gray);
            font-size: 0.9rem;
        }

        /* Form Styles - Reduced spacing */
        .form-group {
            margin-bottom: 1rem;
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 0.4rem;
            color: var(--dark-slate);
            font-weight: 600;
            font-size: 0.85rem;
            letter-spacing: 0.3px;
        }

        .form-control,
        .form-textarea {
            width: 100%;
            padding: 0.75rem 0.9rem 0.75rem 2.8rem;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            font-size: 0.9rem;
            color: var(--dark-slate);
            background: var(--light-gray);
            transition: all 0.3s ease;
            font-family: 'Work Sans', sans-serif;
        }

        .form-textarea {
            min-height: 80px;
            resize: vertical;
        }

        .form-control:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--secondary-teal);
            background: var(--white);
            box-shadow: 0 0 0 4px rgba(8, 145, 178, 0.1);
        }

        .form-control::placeholder,
        .form-textarea::placeholder {
            color: var(--warm-gray);
            opacity: 0.7;
        }

        .input-icon {
            position: absolute;
            left: 0.9rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--warm-gray);
            font-size: 1rem;
            transition: color 0.3s ease;
        }

        .form-control:focus~.input-icon,
        .form-textarea:focus~.input-icon {
            color: var(--secondary-teal);
        }

        /* For textarea icon positioning */
        .textarea-wrapper .input-icon {
            top: 1.2rem;
            transform: none;
        }

        /* Password Toggle */
        .password-toggle {
            position: absolute;
            right: 0.9rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--warm-gray);
            cursor: pointer;
            font-size: 1rem;
            transition: color 0.3s ease;
        }

        .password-toggle:hover {
            color: var(--secondary-teal);
        }

        /* Register Button - Reduced padding */
        .btn-register {
            width: 100%;
            padding: 0.85rem;
            background: linear-gradient(135deg, var(--primary-navy), var(--secondary-teal));
            border: none;
            border-radius: 8px;
            color: var(--white);
            font-weight: 700;
            font-size: 0.95rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            margin-top: 0.5rem;
        }

        .btn-register::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s;
        }

        .btn-register:hover::before {
            left: 100%;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(8, 145, 178, 0.4);
        }

        .btn-register:active {
            transform: translateY(0);
        }

        /* Login Link - Reduced spacing */
        .login-link {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border-color);
        }

        .login-link p {
            color: var(--warm-gray);
            font-size: 0.9rem;
            margin: 0;
        }

        .login-link a {
            color: var(--secondary-teal);
            text-decoration: none;
            font-weight: 700;
            transition: color 0.3s ease;
        }

        .login-link a:hover {
            color: var(--accent-gold);
        }

        /* Back to Home - Reduced margin */
        .back-home {
            text-align: center;
            margin-top: 1.2rem;
        }

        .back-home a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .back-home a:hover {
            color: var(--white);
            gap: 0.8rem;
        }

        /* Alert Messages - Reduced padding */
        .alert {
            padding: 0.8rem;
            border-radius: 8px;
            margin-bottom: 1.2rem;
            border: 1px solid;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .alert-error {
            background: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }

        .alert-success {
            background: #f0fdf4;
            border-color: #bbf7d0;
            color: #166534;
        }

        /* Form Row for responsive layout */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        @media (max-width: 576px) {
            body {
                padding: 1rem 0;
            }

            .register-card {
                padding: 1.5rem 1.2rem;
            }

            .register-header h2 {
                font-size: 1.5rem;
            }

            .brand-logo {
                font-size: 1.8rem;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .register-brand {
                margin-bottom: 1.2rem;
            }

            .register-header {
                margin-bottom: 1.2rem;
            }
        }
    </style>
</head>

<body>

    <!-- Floating Background Icons -->
    <i class="fas fa-dumbbell floating-icon icon-1"></i>
    <i class="fas fa-heartbeat floating-icon icon-2"></i>
    <i class="fas fa-trophy floating-icon icon-3"></i>
    <i class="fas fa-running floating-icon icon-4"></i>

    <div class="register-container">
        <div class="register-card">
            <!-- Brand -->
            <div class="register-brand">
                <img src="../img/flexfit_logo.png" alt="FlexFit Logo" style="height: 50px; margin-bottom: 1rem;">
                <p class="brand-tagline">Start Your Fitness Journey Today</p>
            </div>

            <!-- Header -->
            <div class="register-header">
                <h2>Create Account</h2>
                <p>Join our community of fitness enthusiasts</p>
            </div>

            <!-- Alert Messages (if any) -->
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>Registration failed. Please try again or email already exists.</span>
                </div>
                <?php
            endif; ?>

            <!-- Registration Form -->
            <form action="controller/register.php" method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <div style="position: relative;">
                            <input type="text" name="name" class="form-control" placeholder="Enter your full name"
                                required>
                            <i class="fas fa-user input-icon"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <div style="position: relative;">
                            <input type="email" name="email" class="form-control" placeholder="Enter your email"
                                required>
                            <i class="fas fa-envelope input-icon"></i>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <div style="position: relative;">
                            <input type="password" name="password" id="password" class="form-control"
                                placeholder="At least 8 characters" required minlength="8">
                            <i class="fas fa-lock input-icon"></i>
                            <button type="button" class="password-toggle"
                                onclick="togglePassword('password', 'toggleIcon')">
                                <i class="fas fa-eye" id="toggleIcon"></i>
                            </button>
                            <div class="invalid-feedback">Password must be at least 8 characters long.</div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Confirm Password</label>
                        <div style="position: relative;">
                            <input type="password" name="confirm_password" id="confirm_password" class="form-control"
                                placeholder="Re-enter password" required>
                            <i class="fas fa-lock input-icon"></i>
                            <button type="button" class="password-toggle"
                                onclick="togglePassword('confirm_password', 'confirmToggleIcon')">
                                <i class="fas fa-eye" id="confirmToggleIcon"></i>
                            </button>
                            <div class="invalid-feedback">Please confirm your password.</div>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group" style="grid-column: span 2;">
                        <label class="form-label">Phone Number</label>
                        <div style="position: relative;">
                            <input type="tel" name="phone" id="phone" class="form-control"
                                placeholder="10-digit phone number" required pattern="\d{10}" maxlength="10">
                            <i class="fas fa-phone input-icon"></i>
                            <div class="invalid-feedback">Please enter a valid 10-digit phone number.</div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Address</label>
                    <div style="position: relative;" class="textarea-wrapper">
                        <textarea name="address" class="form-textarea" placeholder="Enter your complete address"
                            required></textarea>
                        <i class="fas fa-map-marker-alt input-icon"></i>
                    </div>
                </div>

                <button type="submit" name="register" class="btn-register">
                    Create Account
                </button>
            </form>

            <!-- Login Link -->
            <div class="login-link">
                <p>Already have an account? <a href="login.php">Sign In</a></p>
            </div>
        </div>

        <!-- Back to Home -->
        <div class="back-home">
            <a href="../index.php">
                <i class="fas fa-arrow-left"></i>
                Back to Home
            </a>
        </div>
    </div>

    <script>
        // Password Toggle
        function togglePassword(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const toggleIcon = document.getElementById(iconId);

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Form Animation
        document.addEventListener('DOMContentLoaded', function () {
            const registerCard = document.querySelector('.register-card');
            registerCard.style.opacity = '0';
            registerCard.style.transform = 'translateY(30px)';

            setTimeout(() => {
                registerCard.style.transition = 'all 0.8s cubic-bezier(0.23, 1, 0.32, 1)';
                registerCard.style.opacity = '1';
                registerCard.style.transform = 'translateY(0)';
            }, 100);
        });

        // Form Validation Enhancement
        const form = document.querySelector('form');
        form.addEventListener('submit', function (e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const phone = document.getElementById('phone').value;
            let isValid = true;

            // Clear previous validation states
            form.classList.remove('was-validated');

            // Password length check
            if (password.length < 8) {
                document.getElementById('password').classList.add('is-invalid');
                isValid = false;
            } else {
                document.getElementById('password').classList.remove('is-invalid');
            }

            // Password match check
            if (password !== confirmPassword) {
                const confirmInput = document.getElementById('confirm_password');
                confirmInput.classList.add('is-invalid');
                confirmInput.nextElementSibling.nextElementSibling.nextElementSibling.textContent = "Passwords do not match.";
                isValid = false;
            } else {
                document.getElementById('confirm_password').classList.remove('is-invalid');
            }

            // Phone number length check
            if (phone.length !== 10 || !/^\d+$/.test(phone)) {
                document.getElementById('phone').classList.add('is-invalid');
                isValid = false;
            } else {
                document.getElementById('phone').classList.remove('is-invalid');
            }

            if (!isValid) {
                e.preventDefault();
                e.stopPropagation();
            }

            form.classList.add('was-validated');
        });
    </script>

</body>

</html>