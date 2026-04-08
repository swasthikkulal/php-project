<?php
include "../config.php";
$main = new Main();

if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit;
}

$product_id = $_GET['id'];
$product = $admin->ret("SELECT products.*, category.name as category_name FROM products JOIN category ON products.category_id = category.id WHERE products.id='$product_id'")->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header("Location: products.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - FlexFit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Text:wght@400;600;700&family=Work+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
            color: var(--dark-slate);
            min-height: 100vh;
        }

        h1, h2, h3, h4, h5 {
            font-family: 'Crimson Text', serif;
            font-weight: 600;
        }

        /* Background Pattern */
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
        }

        .navbar {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            padding: 1.5rem 0;
            border-bottom: 1px solid var(--border-color);
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            color: var(--primary-navy) !important;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .product-detail-section {
            padding: 4rem 0;
            position: relative;
            z-index: 1;
        }

        /* Back Button */
        .btn-back {
            color: var(--warm-gray);
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 2rem;
            transition: all 0.3s;
            font-size: 0.95rem;
        }

        .btn-back:hover {
            color: var(--secondary-teal);
            gap: 0.8rem;
        }

        /* Product Image Container */
        .product-image-wrapper {
            background: var(--white);
            border-radius: 16px;
            padding: 3rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            position: relative;
            overflow: hidden;
            margin-bottom: 2rem;
            border: 1px solid var(--border-color);
        }

        .product-image {
            width: 100%;
            height: auto;
            max-height: 500px;
            object-fit: contain;
            border-radius: 12px;
        }

        .stock-badge {
            position: absolute;
            top: 2rem;
            right: 2rem;
            background: var(--secondary-teal);
            color: var(--white);
            padding: 0.6rem 1.2rem;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 12px rgba(8, 145, 178, 0.3);
        }

        /* Product Info Container */
        .product-info-wrapper {
            background: var(--white);
            border-radius: 16px;
            padding: 3rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border: 1px solid var(--border-color);
        }

        .breadcrumb {
            background: transparent;
            padding: 0;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }

        .breadcrumb-item + .breadcrumb-item::before {
            content: "›";
            color: var(--warm-gray);
        }

        .breadcrumb-item a {
            color: var(--secondary-teal);
            text-decoration: none;
            transition: color 0.3s;
        }

        .breadcrumb-item a:hover {
            color: var(--accent-gold);
        }

        .breadcrumb-item.active {
            color: var(--warm-gray);
        }

        .product-category-badge {
            display: inline-block;
            background: linear-gradient(135deg, var(--light-gray), #e8f4f8);
            color: var(--secondary-teal);
            padding: 0.5rem 1.2rem;
            border-radius: 25px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1rem;
            border: 1px solid rgba(8, 145, 178, 0.2);
        }

        .product-title {
            font-size: 2.5rem;
            color: var(--dark-slate);
            margin-bottom: 1.5rem;
            line-height: 1.2;
            font-weight: 700;
        }

        .product-price-section {
            background: var(--light-gray);
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            border: 2px solid var(--border-color);
        }

        .price-label {
            font-size: 0.85rem;
            color: var(--warm-gray);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .product-price {
            font-size: 3rem;
            font-weight: 700;
            color: var(--secondary-teal);
            font-family: 'Crimson Text', serif;
            line-height: 1;
        }

        .product-description {
            color: var(--warm-gray);
            line-height: 1.9;
            margin-bottom: 2rem;
            font-size: 1.05rem;
            border-left: 3px solid var(--secondary-teal);
            padding-left: 1.5rem;
        }

        /* Quantity Selector */
        .quantity-section {
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid var(--border-color);
        }

        .quantity-label {
            font-weight: 600;
            color: var(--dark-slate);
            margin-bottom: 1rem;
            font-size: 0.95rem;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .quantity-btn {
            width: 40px;
            height: 40px;
            border: 2px solid var(--border-color);
            background: var(--white);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            color: var(--dark-slate);
            font-weight: 600;
        }

        .quantity-btn:hover {
            border-color: var(--secondary-teal);
            color: var(--secondary-teal);
            background: var(--light-gray);
        }

        .quantity-input {
            width: 80px;
            padding: 0.7rem;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            text-align: center;
            font-weight: 600;
            font-size: 1.1rem;
            color: var(--dark-slate);
        }

        .quantity-input:focus {
            outline: none;
            border-color: var(--secondary-teal);
            box-shadow: 0 0 0 3px rgba(8, 145, 178, 0.1);
        }

        /* Add to Cart Button */
        .btn-add-to-cart {
            width: 100%;
            background: linear-gradient(135deg, var(--secondary-teal), var(--primary-navy));
            color: var(--white);
            padding: 1.2rem;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.8rem;
            margin-bottom: 1rem;
        }

        .btn-add-to-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(8, 145, 178, 0.4);
        }

        .btn-add-to-cart i {
            font-size: 1.3rem;
        }

        /* Product Meta */
        .product-meta {
            background: var(--light-gray);
            padding: 1.5rem;
            border-radius: 12px;
            margin-top: 2rem;
        }

        .meta-title {
            font-weight: 700;
            color: var(--dark-slate);
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        .meta-item {
            display: flex;
            justify-content: space-between;
            padding: 0.8rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .meta-item:last-child {
            border-bottom: none;
        }

        .meta-label {
            font-weight: 600;
            color: var(--warm-gray);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .meta-label i {
            color: var(--secondary-teal);
            font-size: 0.9rem;
        }

        .meta-value {
            color: var(--dark-slate);
            font-weight: 500;
        }

        /* Features List */
        .product-features {
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid var(--border-color);
        }

        .features-title {
            font-weight: 700;
            color: var(--dark-slate);
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.6rem 0;
            color: var(--warm-gray);
        }

        .feature-item i {
            color: var(--secondary-teal);
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .product-title {
                font-size: 2rem;
            }

            .product-price {
                font-size: 2.2rem;
            }

            .product-image-wrapper,
            .product-info-wrapper {
                padding: 2rem;
            }
        }
    </style>
</head>
<body>



<section class="product-detail-section">
    <div class="container">
        <a href="products.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Products
        </a>

        <div class="row">
            <!-- Product Image -->
            <div class="col-lg-6">
                <div class="product-image-wrapper">
                    <?php
$imageFilename = $product['image'];
$fsPath = dirname(__DIR__) . "/upload/" . $imageFilename;
$urlPath = "../upload/" . $imageFilename;

if ($imageFilename && file_exists($fsPath)):
?>
                        <img src="<?php echo htmlspecialchars($urlPath); ?>" class="product-image" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <?php
else: ?>
                        <img src="https://via.placeholder.com/600x600/f8fafc/0891b2?text=<?php echo urlencode($product['name']); ?>" class="product-image" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <?php
endif; ?>
                    
                    <span class="stock-badge">
                        <i class="fas fa-check-circle"></i>
                        <?php echo $product['stock']; ?> In Stock
                    </span>
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-lg-6">
                <div class="product-info-wrapper">
                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="products.php">Products</a></li>
                            <li class="breadcrumb-item"><a href="products.php?category=<?php echo $product['category_id']; ?>"><?php echo htmlspecialchars($product['category_name']); ?></a></li>
                            <li class="breadcrumb-item active"><?php echo htmlspecialchars($product['name']); ?></li>
                        </ol>
                    </nav>

                    <!-- Category Badge -->
                    <span class="product-category-badge">
                        <i class="fas fa-tag"></i> <?php echo htmlspecialchars($product['category_name']); ?>
                    </span>

                    <!-- Product Title -->
                    <h1 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h1>

                    <!-- Price Section -->
                    <div class="product-price-section">
                        <div class="price-label">Price</div>
                        <div class="product-price">₹<?php echo number_format($product['price'], 2); ?></div>
                    </div>

                    <!-- Description -->
                    <p class="product-description">
                        <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                    </p>

                    <!-- Add to Cart Form -->
                    <form action="controller/order_product.php" method="POST">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <input type="hidden" name="name" value="<?php echo htmlspecialchars($product['name']); ?>">
                        <input type="hidden" name="price" value="<?php echo $product['price']; ?>">

                        <!-- Quantity -->
                        <div class="quantity-section">
                            <div class="quantity-label">Quantity</div>
                            <div class="quantity-controls">
                                <button type="button" class="quantity-btn" onclick="decreaseQuantity()">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" name="quantity" id="quantityInput" value="1" min="1" max="<?php echo $product['stock']; ?>" class="quantity-input" required>
                                <button type="button" class="quantity-btn" onclick="increaseQuantity()">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Add to Cart Button -->
                        <button type="submit" name="add_to_cart" class="btn-add-to-cart">
                            <i class="fas fa-shopping-cart"></i>
                            Add to Cart
                        </button>
                    </form>

                    <!-- Product Meta -->
                    <div class="product-meta">
                        <h5 class="meta-title">Product Information</h5>
                        <div class="meta-item">
                            <span class="meta-label">
                                <i class="fas fa-box"></i> Availability
                            </span>
                            <span class="meta-value"><?php echo $product['stock'] > 0 ? $product['stock'] . ' units in stock' : 'Out of Stock'; ?></span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">
                                <i class="fas fa-layer-group"></i> Category
                            </span>
                            <span class="meta-value"><?php echo htmlspecialchars($product['category_name']); ?></span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">
                                <i class="fas fa-barcode"></i> Product ID
                            </span>
                            <span class="meta-value">#<?php echo str_pad($product['id'], 6, '0', STR_PAD_LEFT); ?></span>
                        </div>
                    </div>

                    <!-- Features -->
                    <div class="product-features">
                        <h5 class="features-title">Why Choose This Product?</h5>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>High quality and durable materials</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Fast and secure delivery</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>30-day money-back guarantee</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Expert customer support</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include "components/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Quantity Controls
    function increaseQuantity() {
        const input = document.getElementById('quantityInput');
        const max = parseInt(input.getAttribute('max'));
        if (parseInt(input.value) < max) {
            input.value = parseInt(input.value) + 1;
        }
    }

    function decreaseQuantity() {
        const input = document.getElementById('quantityInput');
        if (parseInt(input.value) > 1) {
            input.value = parseInt(input.value) - 1;
        }
    }
</script>

</body>
</html>
