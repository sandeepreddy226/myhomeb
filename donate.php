<?php 
// donate.php - Donation Page with Razorpay Integration

// Define ROOT_PATH
define('ROOT_PATH', true);

// Include header
include 'includes/header.php';
?>

<section class="checkout-wrapper">
    <div class="checkout-container">

        <div class="product-details">
            <h1 class="product-name">Support My Home Organization</h1>
            <div class="accent-line"></div>

            <p class="product-info">
                Your donation helps provide education for underprivileged children,
                food for needy families, care for senior citizens, medical assistance,
                and community welfare programs. Every contribution brings hope,
                dignity, and a brighter future to those who need it most.
            </p>

            <div class="product-image-box">
                <img src="assets/images/about/d.png" alt="Support My Home Organization">
            </div>
        </div>

        <div class="payment-card-wrapper">
            <div class="payment-card">

                <div class="card-content">
                    <h2 class="card-title">Payment Details</h2>
                    <div class="accent-line"></div>

                    <div id="payment-status" style="display: none;"></div>

                    <form id="donation-form">
                        <div class="form-row">
                            <label>Amount (Rs.) *</label>
                            <input type="number" id="amount" placeholder="Enter amount" required min="1" step="1">
                        </div>

                        <div class="form-row">
                            <label>Email *</label>
                            <input type="email" id="email" placeholder="Enter your email" required>
                        </div>

                        <div class="form-row">
                            <label>Phone *</label>
                            <input type="tel" id="phone" placeholder="Enter phone number" required>
                        </div>

                        <div class="form-row">
                            <label>Full Name *</label>
                            <input type="text" id="name" placeholder="Enter your name" required>
                        </div>

                        <button type="submit" id="donate-btn" class="pay-submit-btn" style="width: 100%; margin-top: 10px;">
                            <i class="fas fa-hand-holding-heart"></i> Donate Now
                        </button>
                    </form>
                </div>

                <div class="card-footer">
                    <div class="trust-icons">
                        <img src="assets/images/logos/r.jpg" alt="Razorpay" style="height: 30px;">
                        <img src="assets/images/logos/visa.png" alt="Visa" style="height: 20px;">
                        <img src="assets/images/logos/mastercard.png" alt="Mastercard" style="height: 20px;">
                        <img src="assets/images/logos/upi.png" alt="UPI" style="height: 20px;">
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Razorpay Checkout Script -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.getElementById('donation-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Get form data
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const amount = document.getElementById('amount').value.trim();
    
    // Validate
    if (!name || !email || !phone || !amount) {
        alert('Please fill all fields');
        return;
    }
    
    if (parseInt(amount) < 1) {
        alert('Minimum donation amount is ₹1');
        return;
    }
    
    // Show loading
    const btn = document.getElementById('donate-btn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    btn.disabled = true;
    
    // Create order via AJAX
    fetch('create-order.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({
            name: name,
            email: email,
            phone: phone,
            amount: amount
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Open Razorpay Checkout
            var options = {
                "key": data.key,
                "amount": data.amount,
                "currency": "INR",
                "name": "My Home Organization",
                "description": "Donation",
                "image": "assets/images/fav.png",
                "order_id": data.order_id,
                "handler": function (response) {
                    // Payment successful - verify
                    verifyPayment(response);
                },
                "prefill": {
                    "name": data.name,
                    "email": data.email,
                    "contact": data.phone
                },
                "notes": {
                    "address": "My Home Organization Donation"
                },
                "theme": {
                    "color": "#0e913d"
                },
                "modal": {
                    "ondismiss": function() {
                        btn.innerHTML = '<i class="fas fa-hand-holding-heart"></i> Donate Now';
                        btn.disabled = false;
                    }
                }
            };
            
            var rzp = new Razorpay(options);
            rzp.open();
            
        } else {
            alert(data.message || 'Failed to create order');
            btn.innerHTML = '<i class="fas fa-hand-holding-heart"></i> Donate Now';
            btn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Something went wrong. Please try again.');
        btn.innerHTML = '<i class="fas fa-hand-holding-heart"></i> Donate Now';
        btn.disabled = false;
    });
});

// Verify payment
function verifyPayment(response) {
    const btn = document.getElementById('donate-btn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Verifying...';
    btn.disabled = true;
    
    // Create a form to submit payment verification
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'verify-payment.php';
    
    // Add payment details
    const fields = {
        'razorpay_payment_id': response.razorpay_payment_id,
        'razorpay_order_id': response.razorpay_order_id,
        'razorpay_signature': response.razorpay_signature
    };
    
    for (const [key, value] of Object.entries(fields)) {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = key;
        input.value = value;
        form.appendChild(input);
    }
    
    document.body.appendChild(form);
    form.submit();
}
</script>

<style>
    .checkout-wrapper {
        font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        min-height: 100vh;
        display: flex;
        align-items: center;
        position: relative;
        background-color: #ffffff;
        overflow: hidden;
        padding: 40px 0;
    }

    .checkout-wrapper::after {
        content: "";
        position: absolute;
        right: 0;
        top: 0;
        width: 25%;
        height: 100%;
        background-color: #f1f1f1;
        background-image: url('https://www.transparenttextures.com/patterns/cubes.png');
        z-index: 1;
    }

    .checkout-container {
        max-width: 1100px;
        width: 90%;
        margin: 0 auto;
        display: flex;
        position: relative;
        z-index: 2;
        padding: 20px 0;
        gap: 40px;
    }

    .product-details {
        flex: 1.2;
        padding-right: 50px;
    }

    .product-name {
        font-size: 32px;
        font-weight: 700;
        margin: 0;
        color: #333;
    }

    .accent-line {
        width: 35px;
        height: 4px;
        background: #0e913d;
        margin: 15px 0 25px;
    }

    .product-info {
        color: #666;
        line-height: 1.8;
        font-size: 16px;
        margin-bottom: 30px;
        max-width: 600px;
    }

    .product-image-box {
        background: #fdfdfd;
        padding: 20px 0;
        margin-bottom: 30px;
    }

    .product-image-box img {
        max-width: 100%;
        display: block;
        height: auto;
    }

    .payment-card-wrapper {
        flex: 0.8;
        display: flex;
        align-items: center;
        min-width: 400px;
    }

    .payment-card {
        background: #fff;
        width: 100%;
        border-radius: 12px;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .card-content {
        padding: 40px;
    }

    .card-title {
        font-size: 22px;
        font-weight: 600;
        color: #333;
        margin: 0;
    }

    .form-row {
        display: flex;
        align-items: center;
        margin-bottom: 20px;
        gap: 15px;
    }

    .form-row label {
        flex: 0 0 130px;
        font-size: 14px;
        color: #555;
        font-weight: 500;
    }

    .form-row input {
        flex: 1;
        border: 1px solid #eeeeee;
        border-radius: 8px;
        padding: 12px 15px;
        font-size: 14px;
        background: #f9f9f9;
        outline: none;
        transition: all 0.3s;
    }

    .form-row input:focus {
        border-color: #0e913d;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(14, 145, 61, 0.1);
    }

    .card-footer {
        display: flex;
        align-items: center;
        padding: 15px 40px;
        background: #f9f9f9;
        border-top: 1px solid #f0f0f0;
    }

    .trust-icons {
        flex: 1;
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .trust-icons img {
        height: 30px;
        object-fit: contain;
    }

    .pay-submit-btn {
        background: #0e913d !important;
        border: none;
        color: #fff;
        padding: 14px 30px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s;
        width: 100%;
        justify-content: center;
    }

    .pay-submit-btn:hover:not(:disabled) {
        background: #0a7a32 !important;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(14, 145, 61, 0.3);
    }

    .pay-submit-btn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    .pay-submit-btn i {
        font-size: 18px;
    }

    @media (max-width: 991px) {
        .checkout-container {
            flex-direction: column;
            padding: 30px 0;
        }

        .checkout-wrapper::after {
            display: none;
        }

        .product-details {
            padding-right: 0;
            margin-bottom: 30px;
        }

        .payment-card-wrapper {
            min-width: 100%;
        }

        .form-row {
            flex-direction: column;
            align-items: stretch;
        }

        .form-row label {
            flex: auto;
            margin-bottom: 5px;
        }
    }

    input[type=number]::-webkit-inner-spin-button,
    input[type=number]::-webkit-outer-spin-button {
        opacity: 1;
    }
</style>

<?php include 'includes/footer.php'; ?>