<?php
// payment-success.php - Thank You Page

// Define ROOT_PATH
define('ROOT_PATH', true);

// Start session
session_start();

// Check if user came from successful payment
$from_payment = isset($_SESSION['donation_success']) && $_SESSION['donation_success'] === true;

// Get donation receipt data
$receipt = $_SESSION['donation_receipt'] ?? [];

// Clear session flag
if ($from_payment) {
    unset($_SESSION['donation_success']);
    // Keep receipt for display
}

// If not from payment, redirect to home
if (!$from_payment && empty($receipt)) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You - My Home Organization</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f5f5 0%, #e8f5e9 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .thankyou-container {
            background: #fff;
            padding: 50px 40px;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            text-align: center;
            max-width: 600px;
            width: 100%;
            position: relative;
            overflow: hidden;
        }
        .thankyou-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(to right, #0e913d, #4caf50, #81c784);
        }
        .heart-icon {
            font-size: 80px;
            color: #e91e63;
            margin-bottom: 20px;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        h1 {
            font-size: 36px;
            color: #0e913d;
            margin: 0 0 10px 0;
        }
        .subtitle {
            font-size: 18px;
            color: #666;
            margin: 10px 0 20px;
            line-height: 1.6;
        }
        .receipt-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            margin: 25px 0;
            text-align: left;
        }
        .receipt-box h3 {
            color: #333;
            margin: 0 0 15px 0;
            font-size: 16px;
            text-align: center;
        }
        .receipt-box .row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .receipt-box .row:last-child {
            border-bottom: none;
        }
        .receipt-box .label {
            color: #888;
            font-size: 14px;
        }
        .receipt-box .value {
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }
        .impact-section {
            background: #f0faf0;
            padding: 20px;
            border-radius: 12px;
            margin: 25px 0;
            text-align: left;
        }
        .impact-section h3 {
            color: #0e913d;
            margin: 0 0 15px 0;
            font-size: 16px;
        }
        .impact-section ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .impact-section ul li {
            padding: 8px 0;
            color: #555;
            font-size: 14px;
            border-bottom: 1px solid #e0f0e0;
        }
        .impact-section ul li:last-child {
            border-bottom: none;
        }
        .impact-section ul li i {
            color: #0e913d;
            margin-right: 10px;
        }
        .btn-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 25px;
        }
        .btn {
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
        }
        .btn-primary {
            background: #0e913d;
            color: #fff;
        }
        .btn-primary:hover {
            background: #0a7a32;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(14, 145, 61, 0.3);
        }
        .btn-outline {
            border: 2px solid #0e913d;
            color: #0e913d;
            background: transparent;
        }
        .btn-outline:hover {
            background: #0e913d;
            color: #fff;
        }
        .footer-note {
            margin-top: 25px;
            color: #888;
            font-size: 14px;
        }
        .footer-note i {
            color: #e91e63;
        }
        .share-section {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .share-section p {
            color: #888;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .share-icons {
            display: flex;
            gap: 15px;
            justify-content: center;
        }
        .share-icons a {
            color: #666;
            font-size: 24px;
            transition: all 0.3s;
        }
        .share-icons a:hover {
            color: #0e913d;
            transform: translateY(-3px);
        }
        @media (max-width: 480px) {
            .thankyou-container {
                padding: 30px 20px;
            }
            h1 {
                font-size: 28px;
            }
            .btn-group {
                flex-direction: column;
            }
            .btn {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="thankyou-container">
        <div class="heart-icon">
            <i class="fas fa-heart"></i>
        </div>
        
        <h1>Thank You! ❤️</h1>
        <p class="subtitle">
            Your generous donation will help us continue our mission of serving the community.
        </p>
        
        <?php if (!empty($receipt)): ?>
        <div class="receipt-box">
            <h3><i class="fas fa-receipt"></i> Donation Receipt</h3>
            <div class="row">
                <span class="label">Payment ID</span>
                <span class="value"><?php echo htmlspecialchars($receipt['payment_id'] ?? 'N/A'); ?></span>
            </div>
            <div class="row">
                <span class="label">Order ID</span>
                <span class="value"><?php echo htmlspecialchars($receipt['order_id'] ?? 'N/A'); ?></span>
            </div>
            <div class="row">
                <span class="label">Amount</span>
                <span class="value">₹<?php echo number_format($receipt['amount'] ?? 0, 2); ?></span>
            </div>
            <div class="row">
                <span class="label">Donor Name</span>
                <span class="value"><?php echo htmlspecialchars($receipt['name'] ?? 'Anonymous'); ?></span>
            </div>
            <div class="row">
                <span class="label">Date</span>
                <span class="value"><?php echo date('F d, Y h:i A'); ?></span>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="impact-section">
            <h3><i class="fas fa-hand-holding-heart"></i> Your Support Will Help Us:</h3>
            <ul>
                <li><i class="fas fa-check-circle"></i> Support children's education with school supplies and books</li>
                <li><i class="fas fa-check-circle"></i> Provide nutritious meals to families in need</li>
                <li><i class="fas fa-check-circle"></i> Care for elderly people with dignity and compassion</li>
                <li><i class="fas fa-check-circle"></i> Offer medical assistance to those who can't afford it</li>
                <li><i class="fas fa-check-circle"></i> Strengthen communities through welfare programs</li>
            </ul>
        </div>
        
        <div class="btn-group">
            <a href="index.php" class="btn btn-primary">
                <i class="fas fa-home"></i> Back to Home
            </a>
            <a href="donate.php" class="btn btn-outline">
                <i class="fas fa-hand-holding-heart"></i> Donate Again
            </a>
        </div>
        
        <div class="share-section">
            <p><i class="fas fa-share-alt"></i> Share this cause with your friends</p>
            <div class="share-icons">
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(BASE_URL); ?>" target="_blank"><i class="fab fa-facebook"></i></a>
                <a href="https://twitter.com/intent/tweet?text=Support%20My%20Home%20Organization&url=<?php echo urlencode(BASE_URL); ?>" target="_blank"><i class="fab fa-twitter"></i></a>
                <a href="https://wa.me/?text=Support%20My%20Home%20Organization%20-%20<?php echo urlencode(BASE_URL); ?>" target="_blank"><i class="fab fa-whatsapp"></i></a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode(BASE_URL); ?>" target="_blank"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
        
        <p class="footer-note">
            <i class="fas fa-shield-alt"></i> Your payment was secure and verified. 
            You will receive a confirmation email shortly.
        </p>
    </div>
</body>
</html>