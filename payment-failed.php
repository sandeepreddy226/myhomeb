<?php
// payment-failed.php - Payment Failed Page

// Define ROOT_PATH
define('ROOT_PATH', true);

// Start session
session_start();

// Clear session data on failure
if (isset($_SESSION['donation_data'])) {
    unset($_SESSION['donation_data']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Failed - My Home Organization</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .failed-container {
            background: #fff;
            padding: 50px 40px;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 500px;
            width: 100%;
        }
        .icon {
            font-size: 80px;
            color: #dc3545;
            margin-bottom: 20px;
        }
        h1 {
            color: #dc3545;
            margin: 0 0 10px 0;
            font-size: 32px;
        }
        p {
            color: #666;
            line-height: 1.6;
            margin: 10px 0 20px;
        }
        .reasons {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: left;
        }
        .reasons h4 {
            color: #333;
            margin: 0 0 10px 0;
            font-size: 16px;
        }
        .reasons ul {
            padding-left: 20px;
            color: #555;
            font-size: 14px;
        }
        .reasons ul li {
            margin: 5px 0;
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
        .btn-secondary {
            background: #6c757d;
            color: #fff;
        }
        .btn-secondary:hover {
            background: #5a6268;
        }
        .support-text {
            margin-top: 20px;
            color: #888;
            font-size: 14px;
        }
        .support-text a {
            color: #0e913d;
            text-decoration: none;
        }
        .support-text a:hover {
            text-decoration: underline;
        }
        .tips {
            margin-top: 15px;
            padding: 15px;
            background: #fff8e1;
            border-radius: 8px;
            border-left: 4px solid #ffc107;
            text-align: left;
        }
        .tips h4 {
            color: #856404;
            font-size: 14px;
            margin-bottom: 5px;
        }
        .tips p {
            color: #856404;
            font-size: 13px;
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="failed-container">
        <div class="icon">
            <i class="fas fa-times-circle"></i>
        </div>
        
        <h1>Payment Failed</h1>
        <p>We couldn't process your donation. Please try again or use a different payment method.</p>
        
        <div class="reasons">
            <h4><i class="fas fa-info-circle"></i> Possible Reasons:</h4>
            <ul>
                <li>Insufficient balance in your account</li>
                <li>Bank declined the transaction</li>
                <li>Network connectivity issue</li>
                <li>Invalid card details or UPI ID</li>
                <li>Transaction timeout</li>
            </ul>
        </div>
        
        <div class="tips">
            <h4><i class="fas fa-lightbulb"></i> Tips:</h4>
            <p>✓ Make sure you have sufficient balance<br>
            ✓ Check your internet connection<br>
            ✓ Use a different payment method<br>
            ✓ Try again after a few minutes</p>
        </div>
        
        <div class="btn-group">
            <a href="donate.php" class="btn btn-primary">
                <i class="fas fa-redo"></i> Try Again
            </a>
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-home"></i> Go Home
            </a>
        </div>
        
        <p class="support-text">
            <i class="fas fa-headset"></i> Need help? Contact us: 
            <a href="mailto:info@myhome.org">info@myhome.org</a>
        </p>
    </div>
</body>
</html>