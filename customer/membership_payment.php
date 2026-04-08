<?php
include "../config.php";
$main = new Main();
$main->notLogged('user_id', 'login');

if (!isset($_SESSION['pay_membership_id'])) {
    header("Location: membership.php");
    exit;
}

$amount = $_SESSION['pay_amount'];
$mem_id = $_SESSION['pay_membership_id'];
$duration = $_SESSION['pay_duration'] ?? 'N/A';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Payment - FlexFit</title>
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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        h1, h2, h3, h4, h5 {
            font-family: 'Crimson Text', serif;
            font-weight: 600;
        }

        .payment-container {
            width: 100%;
            max-width: 500px;
        }

        /* Payment Card */
        .payment-card {
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border-color);
            overflow: hidden;
        }

        /* Header */
        .payment-header {
            background: var(--white);
            padding: 2rem 2rem 1.5rem;
            text-align: center;
            border-bottom: 1px solid var(--border-color);
        }

        .lock-icon {
            width: 50px;
            height: 50px;
            background: var(--light-gray);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.3rem;
            color: var(--secondary-teal);
        }

        .payment-header h3 {
            font-size: 1.8rem;
            color: var(--dark-slate);
            margin-bottom: 0.3rem;
        }

        .payment-header p {
            color: var(--warm-gray);
            margin: 0;
            font-size: 0.9rem;
        }

        /* Amount Display */
        .amount-section {
            background: var(--light-gray);
            padding: 1.5rem 2rem;
            text-align: center;
            border-bottom: 1px solid var(--border-color);
        }

        .amount-label {
            font-size: 0.85rem;
            color: var(--warm-gray);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .amount-value {
            font-size: 2.5rem;
            color: var(--secondary-teal);
            font-weight: 700;
            font-family: 'Crimson Text', serif;
        }

        .duration-info {
            margin-top: 0.5rem;
            color: var(--warm-gray);
            font-size: 0.9rem;
        }

        /* Payment Body */
        .payment-body {
            padding: 2rem;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 1.2rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.4rem;
            color: var(--dark-slate);
            font-weight: 600;
            font-size: 0.85rem;
        }

        .form-control {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            font-size: 0.95rem;
            color: var(--dark-slate);
            background: var(--white);
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--secondary-teal);
            box-shadow: 0 0 0 3px rgba(8, 145, 178, 0.1);
        }

        .form-control::placeholder {
            color: var(--warm-gray);
            opacity: 0.6;
        }

        /* Payment Button */
        .btn-pay {
            width: 100%;
            padding: 1rem;
            background: var(--secondary-teal);
            border: none;
            border-radius: 8px;
            color: var(--white);
            font-weight: 700;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 0.5rem;
        }

        .btn-pay:hover {
            background: var(--primary-navy);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(8, 145, 178, 0.3);
        }

        .btn-pay i {
            margin-right: 0.5rem;
        }

        /* Cancel Link */
        .cancel-link {
            display: block;
            text-align: center;
            margin-top: 1rem;
            color: var(--warm-gray);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .cancel-link:hover {
            color: var(--dark-slate);
        }

        /* Security Badge */
        .security-info {
            text-align: center;
            padding: 1.5rem 2rem;
            background: var(--light-gray);
            color: var(--warm-gray);
            font-size: 0.8rem;
            border-top: 1px solid var(--border-color);
        }

        .security-info i {
            color: var(--secondary-teal);
            margin-right: 0.4rem;
        }

        /* Payment Methods */
        .payment-methods {
            display: flex;
            justify-content: center;
            gap: 0.8rem;
            margin-top: 1.2rem;
            padding-top: 1.2rem;
            border-top: 1px solid var(--border-color);
        }

        .payment-method-icon {
            font-size: 1.8rem;
            color: var(--warm-gray);
            opacity: 0.6;
        }

        @media (max-width: 576px) {
            body {
                padding: 1rem;
            }

            .payment-header h3 {
                font-size: 1.5rem;
            }

            .amount-value {
                font-size: 2rem;
            }

            .payment-body {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>

<div class="payment-container">
    <div class="payment-card">
        <!-- Header -->
        <div class="payment-header">
            <div class="lock-icon">
                <i class="fas fa-lock"></i>
            </div>
            <h3>Secure Payment</h3>
            <p>Complete your membership purchase</p>
        </div>

        <!-- Amount Display -->
        <div class="amount-section">
            <div class="amount-label">Total Amount</div>
            <div class="amount-value">₹<?php echo number_format($amount, 2); ?></div>
            <div class="duration-info">
                <?php echo $duration; ?> Days Membership
            </div>
        </div>

        <!-- Payment Form -->
        <div class="payment-body">
            <form action="controller/membership_payment.php" method="POST" id="paymentForm">
                <input type="hidden" name="membership_id" value="<?php echo $mem_id; ?>">
                <input type="hidden" name="amount" value="<?php echo $amount; ?>">
                
                <div class="form-group">
                    <label class="form-label">Card Number</label>
                    <input type="text" 
                           name="card_number" 
                           class="form-control" 
                           placeholder="1234 5678 9012 3456" 
                           required 
                           maxlength="19"
                           id="cardNumber">
                </div>

                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">Expiry Date</label>
                            <input type="text" 
                                   name="expiry" 
                                   class="form-control" 
                                   placeholder="MM/YY" 
                                   required
                                   maxlength="5"
                                   id="expiryDate">
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label class="form-label">CVV</label>
                            <input type="password" 
                                   name="cvv" 
                                   class="form-control" 
                                   placeholder="123" 
                                   required 
                                   maxlength="3"
                                   id="cvvNumber">
                        </div>
                    </div>
                </div>

                <button type="submit" name="pay_membership" class="btn-pay">
                    <i class="fas fa-lock"></i> Pay Now
                </button>

                <a href="membership.php" class="cancel-link">Cancel Payment</a>

                <div class="payment-methods">
                    <i class="fab fa-cc-visa payment-method-icon"></i>
                    <i class="fab fa-cc-mastercard payment-method-icon"></i>
                    <i class="fab fa-cc-amex payment-method-icon"></i>
                    <i class="fab fa-cc-discover payment-method-icon"></i>
                </div>
            </form>
        </div>

        <!-- Security Info -->
        <div class="security-info">
            <i class="fas fa-shield-alt"></i>
            256-bit SSL encrypted payment
        </div>
    </div>
</div>

<script>
    // Card number formatting
    document.getElementById('cardNumber').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\s+/g, '');
        let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
        e.target.value = formattedValue;
    });

    // Expiry date formatting
    document.getElementById('expiryDate').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length >= 2) {
            value = value.slice(0, 2) + '/' + value.slice(2, 4);
        }
        e.target.value = value;
    });

    // CVV validation
    document.getElementById('cvvNumber').addEventListener('input', function(e) {
        e.target.value = e.target.value.replace(/\D/g, '');
    });

    // Form validation
    document.getElementById('paymentForm').addEventListener('submit', function(e) {
        const cardNumber = document.getElementById('cardNumber').value.replace(/\s/g, '');
        const cvv = document.getElementById('cvvNumber').value;
        
        if (cardNumber.length < 16) {
            e.preventDefault();
            alert('Please enter a valid 16-digit card number.');
            return false;
        }
        
        if (cvv.length !== 3) {
            e.preventDefault();
            alert('Please enter a valid 3-digit CVV.');
            return false;
        }
    });
</script>

</body>
</html>
