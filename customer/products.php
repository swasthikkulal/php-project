<?php
include "../config.php";
$main = new Main();

// Fetch Categories
$categories = $admin->ret("SELECT * FROM category");

// Filter Products
$category_filter = "";
if (isset($_GET['category_id']) && !empty($_GET['category_id'])) {
    $cat_id = $_GET['category_id'];
    $products = $admin->ret("SELECT * FROM products WHERE stock > 0 AND category_id = '$cat_id'");
}
else {
    $products = $admin->ret("SELECT * FROM products WHERE stock > 0");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - FlexFit</title>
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

        /* Professional Scroll Progress Bar */
        .scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary-navy), var(--secondary-teal));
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
            position: relative;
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

        /* Professional Hero Section */
        .hero-section {
            min-height: 85vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, var(--light-gray) 0%, var(--white) 100%);
        }

        .hero-content {
            padding: 8rem 0;
            position: relative;
            z-index: 1;
        }

        .hero-content-left {
            max-width: 700px;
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
        
        .hero-content h1 {
            font-size: 5rem;
            font-weight: 700;
            margin-bottom: 2rem;
            letter-spacing: -2px;
            line-height: 1;
            color: var(--dark-slate);
        }

        .hero-content h1 span {
            color: var(--secondary-teal);
        }
        
        .hero-content p {
            font-size: 1.2rem;
            font-weight: 400;
            margin-bottom: 3rem;
            max-width: 550px;
            line-height: 1.8;
            color: var(--warm-gray);
            animation: fadeInUp 1s ease-out 0.2s backwards;
        }

        .hero-cta {
            background: var(--primary-navy);
            color: var(--white);
            padding: 1.2rem 2.5rem;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            font-size: 1rem;
            letter-spacing: 0.5px;
            animation: fadeInUp 1s ease-out 0.4s backwards;
        }

        .hero-cta:hover {
            background: var(--secondary-teal);
            color: var(--white);
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(8, 145, 178, 0.3);
        }

        /* Professional Features Section */
        .features-section {
            padding: 7rem 0;
            background: var(--white);
            position: relative;
        }

        .feature-row {
            margin-bottom: 6rem;
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }

        .feature-row.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .feature-content {
            padding: 3rem 0;
        }

        .feature-number {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--secondary-teal);
            margin-bottom: 1.5rem;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .feature-content h3 {
            font-size: 2.8rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: var(--primary-navy);
            line-height: 1.2;
        }

        .feature-content p {
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--warm-gray);
            font-weight: 400;
        }

        .feature-image {
            height: 400px;
            background: var(--light-gray);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        .feature-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .feature-row:hover .feature-image img {
            transform: scale(1.05);
        }
        
        /* Professional Products Section */
        .products-section {
            padding: 7rem 0;
            background: var(--light-gray);
            position: relative;
        }

        .section-header {
            margin-bottom: 4rem;
            text-align: center;
        }

        .section-header h2 {
            font-size: 3.5rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--dark-slate);
            letter-spacing: -1px;
        }

        .section-header p {
            font-size: 1.2rem;
            color: var(--warm-gray);
            font-weight: 400;
        }
        
        .product-card {
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.4s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            opacity: 0;
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .product-card:nth-child(1) { animation-delay: 0.1s; }
        .product-card:nth-child(2) { animation-delay: 0.2s; }
        .product-card:nth-child(3) { animation-delay: 0.3s; }
        .product-card:nth-child(4) { animation-delay: 0.4s; }
        .product-card:nth-child(5) { animation-delay: 0.5s; }
        .product-card:nth-child(6) { animation-delay: 0.6s; }
        
        .product-card:hover { 
            border-color: var(--secondary-teal);
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(8, 145, 178, 0.15);
        }
        
        .product-img-wrapper {
            position: relative;
            width: 100%;
            height: 220px;
            overflow: hidden;
            background: var(--light-gray);
        }
        
        .product-img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover;
            transition: transform 0.6s ease;
        }
        
        .product-card:hover .product-img {
            transform: scale(1.1);
        }
        
        .stock-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--primary-navy);
            color: var(--white);
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            z-index: 2;
        }
        
        .product-body { 
            padding: 1.2rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .product-body h5 {
            font-size: 1.15rem;
            font-weight: 600;
            color: var(--dark-slate);
            margin-bottom: 0.8rem;
            font-family: 'Crimson Text', serif;
        }
        
        .product-price { 
            font-size: 1.5rem; 
            color: var(--secondary-teal);
            font-weight: 700;
            margin-bottom: 1rem;
            font-family: 'Crimson Text', serif;
        }
        
        .quantity-input {
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 0.5rem;
            text-align: center;
            font-weight: 500;
            transition: all 0.3s ease;
            margin-bottom: 0.8rem;
            font-size: 0.9rem;
        }
        
        .quantity-input:focus {
            outline: none;
            border-color: var(--secondary-teal);
            box-shadow: 0 0 0 3px rgba(8, 145, 178, 0.1);
        }
        
        .btn-add-cart {
            background: var(--primary-navy);
            color: var(--white);
            border: none;
            padding: 0.6rem 1rem;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
            font-size: 0.85rem;
            text-transform: uppercase;
        }
        
        .btn-add-cart:hover {
            background: var(--secondary-teal);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(8, 145, 178, 0.3);
        }

        /* Professional Steps */
        .how-it-works {
            padding: 7rem 0;
            background: var(--white);
        }

        .step-list {
            max-width: 800px;
            margin: 0 auto;
        }

        .step-item {
            margin-bottom: 4rem;
            padding-left: 120px;
            position: relative;
            opacity: 0;
            transform: translateX(-20px);
            transition: all 0.6s ease;
        }

        .step-item.visible {
            opacity: 1;
            transform: translateX(0);
        }

        .step-num {
            position: absolute;
            left: 0;
            top: 0;
            font-size: 4.5rem;
            font-weight: 700;
            color: var(--border-color);
            font-family: 'Crimson Text', serif;
            line-height: 1;
            transition: all 0.3s ease;
        }

        .step-item:hover .step-num {
            color: var(--secondary-teal);
        }

        .step-item h3 {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--primary-navy);
        }

        .step-item p {
            color: var(--warm-gray);
            line-height: 1.8;
            font-size: 1.05rem;
            font-weight: 400;
        }

        /* Professional Testimonials */
        .testimonials-section {
            padding: 7rem 0;
            background: var(--light-gray);
        }

        .testimonial-card {
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 2.5rem;
            height: 100%;
            transition: all 0.4s ease;
        }

        .testimonial-card:hover {
            border-color: var(--secondary-teal);
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(8, 145, 178, 0.1);
        }

        .testimonial-quote {
            font-size: 3rem;
            color: var(--secondary-teal);
            opacity: 0.3;
            margin-bottom: 1.5rem;
            line-height: 1;
            font-family: 'Crimson Text', serif;
        }

        .testimonial-text {
            color: var(--warm-gray);
            line-height: 1.8;
            font-size: 1.05rem;
            margin-bottom: 2rem;
            font-weight: 400;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
        }

        .testimonial-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--secondary-teal);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            color: var(--white);
            font-weight: 600;
            margin-right: 1rem;
        }

        .testimonial-info h4 {
            color: var(--dark-slate);
            font-weight: 600;
            margin-bottom: 0.2rem;
            font-size: 1rem;
        }

        .testimonial-info p {
            color: var(--warm-gray);
            font-size: 0.9rem;
        }

        /* Professional CTA Section */
        .cta-section {
            padding: 8rem 0;
            background: var(--primary-navy);
            text-align: center;
            position: relative;
        }

        .cta-content h2 {
            font-size: 3.5rem;
            font-weight: 600;
            margin-bottom: 2rem;
            color: var(--white);
            letter-spacing: -1px;
        }

        .cta-content p {
            font-size: 1.3rem;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 3rem;
            font-weight: 400;
        }

        .cta-button {
            background: var(--secondary-teal);
            color: var(--white);
            padding: 1.2rem 3rem;
            border-radius: 6px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            font-size: 1rem;
            letter-spacing: 0.5px;
        }

        .cta-button:hover {
            background: var(--accent-gold);
            color: var(--white);
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(217, 119, 6, 0.3);
        }
        
        .cart-float {
            position: fixed;
            bottom: 40px;
            right: 40px;
            background: var(--secondary-teal);
            color: var(--white);
            width: 65px;
            height: 65px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            box-shadow: 0 8px 25px rgba(8, 145, 178, 0.4);
            z-index: 1000;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .cart-float:hover {
            background: var(--primary-navy);
            transform: scale(1.1) translateY(-5px);
            box-shadow: 0 12px 35px rgba(26, 54, 93, 0.4);
        }
        
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--accent-gold);
            color: var(--white);
            font-size: 0.75rem;
            padding: 5px 9px;
            border-radius: 50%;
            font-weight: 700;
        }

        .section-divider {
            height: 1px;
            background: var(--border-color);
            margin: 0;
        }
        
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 3rem;
            }

            .section-header h2 {
                font-size: 2.5rem;
            }

            .feature-content h3 {
                font-size: 2rem;
            }

            .product-img-wrapper {
                height: 280px;
            }
            
            .cart-float {
                width: 55px;
                height: 55px;
                bottom: 25px;
                right: 25px;
            }

            .step-item {
                padding-left: 80px;
            }

            .step-num {
                font-size: 3rem;
            }

            .cta-content h2 {
                font-size: 2.5rem;
            }
        }

        /* Category Filter Styles */
        .category-filter {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 3rem;
        }

        .category-pill {
            padding: 10px 25px;
            border-radius: 50px;
            background: var(--white);
            border: 1px solid var(--border-color);
            color: var(--warm-gray);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .category-pill:hover, .category-pill.active {
            background: var(--primary-navy);
            color: var(--white);
            border-color: var(--primary-navy);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(26, 54, 93, 0.2);
        }

        .category-pill.active {
            background: var(--secondary-teal);
            border-color: var(--secondary-teal);
        }
    </style>
</head>
<body>

<div class="scroll-progress" id="scrollProgress"></div>

<?php include "components/navbar.php"; ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="hero-content">
            <div class="hero-content-left">
                <h1>Premium Supplements<br>That <span>Deliver Results</span></h1>
                <p>Scientifically formulated nutrition products designed for athletes and fitness enthusiasts who demand excellence in every serving.</p>
                <a href="#products" class="hero-cta">Explore Collection</a>
            </div>
        </div>
    </div>
</section>

<div class="section-divider"></div>

<!-- Features Section -->
<section class="features-section">
    <div class="container">
        <div class="row feature-row align-items-center">
            <div class="col-lg-6 order-lg-1">
                <div class="feature-content">
                    <div class="feature-number">Feature 01</div>
                    <h3>Certified Quality</h3>
                    <p>Every product is third-party tested and certified to meet the highest industry standards. We never compromise on purity or potency.</p>
                </div>
            </div>
            <div class="col-lg-6 order-lg-2">
                <div class="feature-image">
                    <img src="images/image-1.png" alt="Certified Quality">
                </div>
            </div>
        </div>

        <div class="row feature-row align-items-center">
            <div class="col-lg-6 order-lg-2">
                <div class="feature-content">
                    <div class="feature-number">Feature 02</div>
                    <h3>Express Delivery</h3>
                    <p>Your supplements delivered within 2-3 business days. Fast, reliable shipping to ensure you never miss a workout.</p>
                </div>
            </div>
            <div class="col-lg-6 order-lg-1">
                <div class="feature-image">
                    <img src="images/image-2.png" alt="Express Delivery">
                </div>
            </div>
        </div>

        <div class="row feature-row align-items-center">
            <div class="col-lg-6 order-lg-1">
                <div class="feature-content">
                    <div class="feature-number">Feature 03</div>
                    <h3>Expert Guidance</h3>
                    <p>Our certified nutritionists are available 24/7 to help you select the perfect products for your specific fitness goals.</p>
                </div>
            </div>
            <div class="col-lg-6 order-lg-2">
                <div class="feature-image">
                    <img src="images/image-3.png" alt="Expert Guidance">
                </div>
            </div>
        </div>
    </div>
</section>

<div class="section-divider"></div>

<!-- How It Works Section -->
<section class="how-it-works">
    <div class="container">
        <div class="section-header text-center">
            <h2>How It Works</h2>
            <p>Three simple steps to start your journey</p>
        </div>
        <div class="step-list">
            <div class="step-item">
                <div class="step-num">01</div>
                <h3>Browse & Select</h3>
                <p>Explore our curated collection of premium supplements. Each product is carefully selected and tested to ensure maximum effectiveness for your fitness goals.</p>
            </div>
            <div class="step-item">
                <div class="step-num">02</div>
                <h3>Secure Checkout</h3>
                <p>Add items to your cart and complete your purchase through our secure payment gateway. Multiple payment options available for your convenience.</p>
            </div>
            <div class="step-item">
                <div class="step-num">03</div>
                <h3>Track & Receive</h3>
                <p>Monitor your order with real-time tracking and receive your premium supplements at your doorstep with our express delivery service.</p>
            </div>
        </div>
    </div>
</section>

<div class="section-divider"></div>

<!-- Products Section -->
<section class="products-section" id="products">
    <div class="container">
        <div class="section-header">
            <h2>The Collection</h2>
            <p>Premium supplements for peak performance</p>
        </div>

        <!-- Category Filters -->
        <div class="category-filter">
            <a href="products.php#products" class="category-pill <?php echo !isset($_GET['category_id']) ? 'active' : ''; ?>">
                All Products
            </a>
            <?php
// Reset category pointer to reuse if needed, but here we just iterate
while ($cat = $categories->fetch(PDO::FETCH_ASSOC)):
    $isActive = (isset($_GET['category_id']) && $_GET['category_id'] == $cat['id']) ? 'active' : '';
?>
                <a href="products.php?category_id=<?php echo $cat['id']; ?>#products" class="category-pill <?php echo $isActive; ?>">
                    <?php echo htmlspecialchars($cat['name']); ?>
                </a>
            <?php
endwhile; ?>
        </div>

        <div class="row">
            <?php
$product_count = 0;
while ($row = $products->fetch(PDO::FETCH_ASSOC)):
    $product_count++;
?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="product-card">
                    <div class="product-img-wrapper">
                        <?php
    $imageFilename = $row['image'];
    $fsPath = dirname(__DIR__) . "/upload/" . $imageFilename;
    $urlPath = "../upload/" . $imageFilename;

    if ($imageFilename && file_exists($fsPath)):
?>
                            <img src="<?php echo htmlspecialchars($urlPath); ?>" class="product-img" alt="<?php echo htmlspecialchars($row['name']); ?>">
                        <?php
    else: ?>
                            <!-- Image missing: -->
                            <img src="https://via.placeholder.com/400x400/f8fafc/0891b2?text=<?php echo urlencode($row['name']); ?>" class="product-img" alt="<?php echo htmlspecialchars($row['name']); ?>">
                        <?php
    endif; ?>
                        <span class="stock-badge"><?php echo $row['stock']; ?> In Stock</span>
                    </div>
                    <div class="product-body">
                        <h5><?php echo htmlspecialchars($row['name']); ?></h5>
                        <div class="product-price">₹<?php echo number_format($row['price'], 2); ?></div>
                        <a href="product_detail.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-primary w-100 mb-2" style="border-radius: 8px; font-weight: 600;">
                            <i class="fas fa-eye"></i> View Details
                        </a>
                        <form action="controller/order_product.php" method="POST">
                            <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                            <input type="hidden" name="name" value="<?php echo htmlspecialchars($row['name']); ?>">
                            <input type="hidden" name="price" value="<?php echo $row['price']; ?>">
                            <input type="number" name="quantity" value="1" min="1" max="<?php echo $row['stock']; ?>" class="form-control quantity-input">
                            <button type="submit" name="add_to_cart" class="btn btn-add-cart w-100">
                                Add to Cart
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

<!-- Testimonials Section -->
<section class="testimonials-section">
    <div class="container">
        <div class="section-header">
            <h2>Testimonials</h2>
            <p>What our customers are saying</p>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="testimonial-card">
                    <div class="testimonial-quote">"</div>
                    <p class="testimonial-text">FlexFit has completely transformed my training regimen. The quality is exceptional and I've seen remarkable improvements in my performance and recovery.</p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">JD</div>
                        <div class="testimonial-info">
                            <h4>John Doe</h4>
                            <p>Professional Bodybuilder</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="testimonial-card">
                    <div class="testimonial-quote">"</div>
                    <p class="testimonial-text">I recommend FlexFit to all my clients. Their commitment to quality and transparency is unmatched in the industry. Outstanding products and service.</p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">SM</div>
                        <div class="testimonial-info">
                            <h4>Sarah Martinez</h4>
                            <p>Fitness Coach</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="testimonial-card">
                    <div class="testimonial-quote">"</div>
                    <p class="testimonial-text">The difference is night and day. Premium quality supplements delivered fast. FlexFit has become an essential part of my fitness journey.</p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">MJ</div>
                        <div class="testimonial-info">
                            <h4>Mike Johnson</h4>
                            <p>CrossFit Athlete</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Ready to Elevate<br>Your Performance?</h2>
            <p>Join thousands of athletes who trust FlexFit for their nutrition</p>
            <a href="#products" class="cta-button">Start Shopping</a>
        </div>
    </div>
</section>

<a href="cart.php" class="cart-float">
    <i class="fas fa-shopping-cart"></i>
    <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
        <span class="cart-badge"><?php echo count($_SESSION['cart']); ?></span>
    <?php
endif; ?>
</a>
<?php include "components/footer.php"; ?>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    window.addEventListener('scroll', function() {
        const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
        const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scrolled = (winScroll / height) * 100;
        document.getElementById('scrollProgress').style.width = scrolled + '%';
    });

    const observerOptions = {
        threshold: 0.15,
        rootMargin: '0px 0px -100px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);

    document.querySelectorAll('.feature-row, .step-item').forEach(el => {
        observer.observe(el);
    });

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
