<?php
// verify-payment.php - Verify Razorpay Payment

// Define ROOT_PATH
define('ROOT_PATH', true);

// Start session
session_start();

// Load configurations
require_once 'admin/config/db.php';
require_once 'admin/config/razorpay.php';

$error = '';
$success = false;
$donation_data = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Get payment details from Razorpay
        $razorpay_payment_id = $_POST['razorpay_payment_id'] ?? '';
        $razorpay_order_id = $_POST['razorpay_order_id'] ?? '';
        $razorpay_signature = $_POST['razorpay_signature'] ?? '';
        
        // Get donation data from session
        $donation_data = $_SESSION['donation_data'] ?? [];
        
        // Verify signature
        $generated_signature = hash_hmac('sha256', $razorpay_order_id . '|' . $razorpay_payment_id, RAZORPAY_KEY_SECRET);
        
        if ($generated_signature === $razorpay_signature) {
            // Payment verified successfully
            
            // Save to database
            $stmt = $pdo->prepare("
                INSERT INTO donations (
                    name, email, phone, amount, 
                    razorpay_order_id, razorpay_payment_id, razorpay_signature, 
                    status, created_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, 'success', NOW())
            ");
            
            $stmt->execute([
                $donation_data['name'] ?? '',
                $donation_data['email'] ?? '',
                $donation_data['phone'] ?? '',
                ($donation_data['amount'] ?? 0) / 100, // Convert back to rupees
                $razorpay_order_id,
                $razorpay_payment_id,
                $razorpay_signature
            ]);
            
            $success = true;
            
            // Set session flag for thank you page
            $_SESSION['donation_success'] = true;
            $_SESSION['donation_receipt'] = [
                'payment_id' => $razorpay_payment_id,
                'order_id' => $razorpay_order_id,
                'amount' => ($donation_data['amount'] ?? 0) / 100,
                'name' => $donation_data['name'] ?? ''
            ];
            
            // Clear session data
            unset($_SESSION['donation_data']);
            
        } else {
            $error = 'Payment verification failed. Invalid signature.';
        }
        
    } catch (Exception $e) {
        error_log("Payment Verification Error: " . $e->getMessage());
        $error = 'Verification failed: ' . $e->getMessage();
    }
} else {
    $error = 'Invalid request method.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Verification</title>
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
        .verification-container {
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
            margin-bottom: 20px;
        }
        .success .icon { color: #0e913d; }
        .error .icon { color: #dc3545; }
        h2 {
            margin: 0 0 10px 0;
            color: #333;
            font-size: 28px;
        }
        p {
            color: #666;
            line-height: 1.6;
            margin: 10px 0 20px;
        }
        .btn {
            display: inline-block;
            padding: 12px 35px;
            background: #0e913d;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            background: #0a7a32;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(14, 145, 61, 0.3);
        }
        .btn-error {
            background: #dc3545;
        }
        .btn-error:hover {
            background: #c82333;
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
        }
        .payment-details {
            background: #f8f9fa;
            padding: 15px 20px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: left;
        }
        .payment-details p {
            margin: 5px 0;
            color: #555;
            font-size: 14px;
        }
        .payment-details strong {
            color: #333;
        }
        .redirect-text {
            color: #888;
            font-size: 14px;
            margin-top: 20px;
        }
        .redirect-text i {
            color: #0e913d;
        }
        .spinner {
            display: inline-block;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .auto-redirect {
            margin-top: 15px;
            color: #888;
            font-size: 14px;
        }
        .auto-redirect span {
            color: #0e913d;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="verification-container <?php echo $success ? 'success' : 'error'; ?>">
        <?php if ($success): ?>
            <div class="icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2>Payment Successful! 🎉</h2>
            <p>Thank you for your generous donation. Your support helps us make a difference in the community.</p>
            
            <div class="payment-details">
                <p><strong>Payment ID:</strong> <?php echo htmlspecialchars($razorpay_payment_id); ?></p>
                <p><strong>Order ID:</strong> <?php echo htmlspecialchars($razorpay_order_id); ?></p>
                <p><strong>Amount:</strong> ₹<?php echo number_format(($donation_data['amount'] ?? 0) / 100, 2); ?></p>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($donation_data['name'] ?? ''); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($donation_data['email'] ?? ''); ?></p>
            </div>
            
            <a href="payment-success.php" class="btn">
                <i class="fas fa-heart"></i> View Thank You
            </a>
            
            <div class="auto-redirect">
                Redirecting to thank you page in <span id="countdown">5</span> seconds...
            </div>
            
        <?php else: ?>
            <div class="icon">
                <i class="fas fa-times-circle"></i>
            </div>
            <h2>Payment Failed</h2>
            <p><?php echo htmlspecialchars($error); ?></p>
            <a href="donate.php" class="btn btn-error">
                <i class="fas fa-redo"></i> Try Again
            </a>
        <?php endif; ?>
        
        <p class="redirect-text">
            <i class="fas fa-shield-alt"></i> Secure payment powered by Razorpay
        </p>
    </div>

    <?php if ($success): ?>
    <script>
        // Auto redirect after 5 seconds
        let seconds = 5;
        const countdownEl = document.getElementById('countdown');
        
        const interval = setInterval(() => {
            seconds--;
            if (countdownEl) {
                countdownEl.textContent = seconds;
            }
            if (seconds <= 0) {
                clearInterval(interval);
                window.location.href = 'payment-success.php';
            }
        }, 1000);
    </script>
    <?php endif; ?>
</body>
</html>