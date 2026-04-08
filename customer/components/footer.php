<!-- footer.php -->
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

    /* Footer Styles */
    .footer {
        background: linear-gradient(135deg, var(--primary-navy) 0%, var(--dark-slate) 100%);
        color: rgba(255, 255, 255, 0.9);
        padding: 4rem 0 0;
        margin-top: 5rem;
        position: relative;
        overflow: hidden;
    }

    .footer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: 
            linear-gradient(rgba(255, 255, 255, 0.02) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, 0.02) 1px, transparent 1px);
        background-size: 50px 50px;
        pointer-events: none;
        z-index: 0;
    }

    .footer-content {
        position: relative;
        z-index: 1;
    }

    .footer-top {
        padding-bottom: 3rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .footer-brand {
        margin-bottom: 1.5rem;
    }

    .footer-logo {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--white);
        text-decoration: none;
        font-family: 'Crimson Text', serif;
        letter-spacing: 1px;
        text-transform: uppercase;
        display: inline-block;
        margin-bottom: 1rem;
        transition: all 0.3s ease;
    }

    .footer-logo:hover {
        color: var(--secondary-teal);
        transform: translateX(5px);
    }

    .footer-description {
        color: rgba(255, 255, 255, 0.7);
        line-height: 1.8;
        margin-bottom: 1.5rem;
        font-size: 0.95rem;
    }

    .footer-social {
        display: flex;
        gap: 1rem;
        margin-top: 1.5rem;
    }

    .social-link {
        width: 45px;
        height: 45px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        text-decoration: none;
        transition: all 0.3s ease;
        font-size: 1.1rem;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .social-link:hover {
        background: var(--secondary-teal);
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(8, 145, 178, 0.4);
        color: var(--white);
        border-color: var(--secondary-teal);
    }

    .footer-section {
        margin-bottom: 2rem;
    }

    .footer-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--white);
        margin-bottom: 1.5rem;
        font-family: 'Crimson Text', serif;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-links li {
        margin-bottom: 0.8rem;
    }

    .footer-link {
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        transition: all 0.3s ease;
        font-size: 0.95rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .footer-link:hover {
        color: var(--secondary-teal);
        padding-left: 8px;
    }

    .footer-link i {
        font-size: 0.8rem;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .footer-link:hover i {
        opacity: 1;
    }

    .footer-contact {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-contact li {
        margin-bottom: 1rem;
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.95rem;
    }

    .footer-contact i {
        color: var(--secondary-teal);
        font-size: 1.1rem;
        margin-top: 3px;
        min-width: 20px;
    }

    .newsletter-form {
        margin-top: 1rem;
    }

    .newsletter-input-group {
        display: flex;
        gap: 0.5rem;
    }

    .newsletter-input {
        flex: 1;
        padding: 0.9rem 1.2rem;
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.05);
        color: var(--white);
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .newsletter-input::placeholder {
        color: rgba(255, 255, 255, 0.5);
    }

    .newsletter-input:focus {
        outline: none;
        border-color: var(--secondary-teal);
        background: rgba(255, 255, 255, 0.1);
        box-shadow: 0 0 0 3px rgba(8, 145, 178, 0.2);
    }

    .newsletter-btn {
        padding: 0.9rem 1.8rem;
        background: var(--secondary-teal);
        border: none;
        border-radius: 8px;
        color: var(--white);
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.9rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .newsletter-btn:hover {
        background: var(--accent-gold);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(217, 119, 6, 0.4);
    }

    .footer-bottom {
        padding: 2rem 0;
        margin-top: 3rem;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .footer-bottom-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.5rem;
    }

    .footer-copyright {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.9rem;
    }

    .footer-copyright a {
        color: var(--secondary-teal);
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
    }

    .footer-copyright a:hover {
        color: var(--accent-gold);
    }

    .footer-bottom-links {
        display: flex;
        gap: 2rem;
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-bottom-links a {
        color: rgba(255, 255, 255, 0.6);
        text-decoration: none;
        font-size: 0.9rem;
        transition: color 0.3s ease;
    }

    .footer-bottom-links a:hover {
        color: var(--secondary-teal);
    }

    .payment-methods {
        display: flex;
        gap: 1rem;
        margin-top: 1.5rem;
        flex-wrap: wrap;
    }

    .payment-icon {
        width: 50px;
        height: 32px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: rgba(255, 255, 255, 0.7);
        font-size: 1.2rem;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
    }

    .payment-icon:hover {
        background: rgba(255, 255, 255, 0.2);
        border-color: var(--secondary-teal);
        color: var(--white);
        transform: translateY(-3px);
    }

    @media (max-width: 768px) {
        .footer {
            padding: 3rem 0 0;
        }

        .footer-top {
            padding-bottom: 2rem;
        }

        .footer-section {
            margin-bottom: 2.5rem;
        }

        .newsletter-input-group {
            flex-direction: column;
        }

        .newsletter-btn {
            width: 100%;
        }

        .footer-bottom-content {
            flex-direction: column;
            text-align: center;
        }

        .footer-bottom-links {
            flex-direction: column;
            gap: 1rem;
        }
    }
</style>

<footer class="footer">
    <div class="footer-content">
        <div class="container">
            <div class="footer-top">
                <div class="row">
                    <!-- Brand Section -->
                    <div class="col-lg-5 col-md-6">
                        <div class="footer-section">
                            <div class="footer-brand">
                                <a href="index.php" class="footer-logo">FlexFit</a>
                                <p class="footer-description">
                                    Your ultimate destination for fitness excellence.
                                </p>
                            </div>
                            <div class="footer-social">
                                <a href="#" class="social-link" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" class="social-link" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div class="col-lg-3 col-md-6">
                        <div class="footer-section">
                            <h3 class="footer-title">Quick Links</h3>
                            <ul class="footer-links">
                                <li><a href="membership.php" class="footer-link"><i class="fas fa-chevron-right"></i>Membership</a></li>
                                <li><a href="products.php" class="footer-link"><i class="fas fa-chevron-right"></i>Products</a></li>
                                <li><a href="my_membership.php" class="footer-link"><i class="fas fa-chevron-right"></i>My Account</a></li>
                                <li><a href="order_history.php" class="footer-link"><i class="fas fa-chevron-right"></i>Orders</a></li>
                            </ul>
                        </div>
                    </div>

                    <!-- Contact Info -->
                    <div class="col-lg-4 col-md-6">
                        <div class="footer-section">
                            <h3 class="footer-title">Contact</h3>
                            <ul class="footer-contact">
                                <li>
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>Mangaluru, Karnataka</span>
                                </li>
                                <li>
                                    <i class="fas fa-phone-alt"></i>
                                    <span>+91 824 123 4567</span>
                                </li>
                                <li>
                                    <i class="fas fa-envelope"></i>
                                    <span>info@FlexFit.com</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="footer-bottom-content">
                    <div class="footer-copyright">
                        &copy; <?php echo date('Y'); ?> <a href="#">FlexFit</a>. All rights reserved.
                    </div>
                    <ul class="footer-bottom-links">
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms & Conditions</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Scroll to Top Button -->
<style>
    .scroll-to-top {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 50px;
        height: 50px;
        background: var(--secondary-teal);
        color: var(--white);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        cursor: pointer;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        z-index: 1000;
        box-shadow: 0 4px 15px rgba(8, 145, 178, 0.4);
    }

    .scroll-to-top.visible {
        opacity: 1;
        visibility: visible;
    }

    .scroll-to-top:hover {
        background: var(--accent-gold);
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(217, 119, 6, 0.5);
    }
</style>

<button class="scroll-to-top" id="scrollToTop" aria-label="Scroll to top">
    <i class="fas fa-arrow-up"></i>
</button>

<script>
    // Scroll to Top functionality
    const scrollToTopBtn = document.getElementById('scrollToTop');

    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            scrollToTopBtn.classList.add('visible');
        } else {
            scrollToTopBtn.classList.remove('visible');
        }
    });

    scrollToTopBtn.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
</script>
