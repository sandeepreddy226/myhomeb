<?php 
// donate.php - Donation Page with Razorpay Integration

define('ROOT_PATH', true);
include 'includes/header.php';
?>

<section class="checkout-wrapper donate-page">
    <div class="checkout-container">

        <div class="donate-page__left">
            <h1 class="donate-page__title">Support My Home Organization</h1>
            <div class="donate-page__accent"></div>

            <p class="donate-page__info">
                Your donation helps provide education for underprivileged children,
                food for needy families, care for senior citizens, medical assistance,
                and community welfare programs. Every contribution brings hope,
                dignity, and a brighter future to those who need it most.
            </p>

            <div class="donate-page__image-box">
                <img src="assets/images/about/d.png" alt="Support My Home Organization">
            </div>
        </div>

        <div class="donate-page__card-wrap">
            <div class="donate-page__card">

                <div class="donate-page__card-content">
                    <h2 class="donate-page__card-title">Payment Details</h2>
                    <div class="donate-page__accent"></div>

                    <form id="donation-form">
                        <div class="donate-page__form-row">
                            <label for="amount">Amount (Rs.) *</label>
                            <input type="number" id="amount" placeholder="Enter amount" required min="1" step="1">
                        </div>

                        <div class="donate-page__form-row">
                            <label for="email">Email *</label>
                            <input type="email" id="email" placeholder="Enter your email" required>
                        </div>

                        <div class="donate-page__form-row">
                            <label for="phone">Phone *</label>
                            <input type="tel" id="phone" placeholder="Enter phone number" required>
                        </div>

                        <div class="donate-page__form-row">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" placeholder="Enter your name" required>
                        </div>
                    </form>
                </div>

                <div class="donate-page__card-footer">
                    <div class="donate-page__trust-icons">
                        <img class="donate-page__trust-icon" src="assets/images/logos/r.jpg" alt="Razorpay">

                        <img class="donate-page__trust-icon" src="assets/images/logos/u.jpg" alt="UPI">
                    </div>

                    <button type="submit" form="donation-form" id="donate-btn" class="thm-btn donate-page__btn">
                        <span class="thm-btn-text">Donate Now</span>
                        <span class="thm-btn-icon-box">
                            <i class="fas fa-arrow-right"></i>
                        </span>
                    </button>
                </div>

            </div>
        </div>
    </div>
</section>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
function setDonateBtnState(btn, text, iconClass) {
    btn.innerHTML =
        '<span class="thm-btn-text">' + text + '</span>' +
        '<span class="thm-btn-icon-box"><i class="fas ' + iconClass + '"></i></span>';
}

document.getElementById('donation-form').addEventListener('submit', function(e) {
    e.preventDefault();

    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const amount = document.getElementById('amount').value.trim();
    const btn = document.getElementById('donate-btn');

    if (!name || !email || !phone || !amount) {
        alert('Please fill all fields');
        return;
    }

    if (parseInt(amount, 10) < 1) {
        alert('Minimum donation amount is ₹1');
        return;
    }

    setDonateBtnState(btn, 'Processing...', 'fa-spinner fa-spin');
    btn.disabled = true;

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
            var options = {
                key: data.key,
                amount: data.amount,
                currency: 'INR',
                name: 'My Home Organization',
                description: 'Donation',
                image: 'assets/images/fav.png',
                order_id: data.order_id,
                handler: function(response) {
                    verifyPayment(response);
                },
                prefill: {
                    name: data.name,
                    email: data.email,
                    contact: data.phone
                },
                notes: {
                    address: 'My Home Organization Donation'
                },
                theme: {
                    color: '#0e913d'
                },
                modal: {
                    ondismiss: function() {
                        setDonateBtnState(btn, 'Donate Now', 'fa-arrow-right');
                        btn.disabled = false;
                    }
                }
            };

            new Razorpay(options).open();
        } else {
            alert(data.message || 'Failed to create order');
            setDonateBtnState(btn, 'Donate Now', 'fa-arrow-right');
            btn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Something went wrong. Please try again.');
        setDonateBtnState(btn, 'Donate Now', 'fa-arrow-right');
        btn.disabled = false;
    });
});

function verifyPayment(response) {
    const btn = document.getElementById('donate-btn');
    setDonateBtnState(btn, 'Verifying...', 'fa-spinner fa-spin');
    btn.disabled = true;

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'verify-payment.php';

    const fields = {
        razorpay_payment_id: response.razorpay_payment_id,
        razorpay_order_id: response.razorpay_order_id,
        razorpay_signature: response.razorpay_signature
    };

    Object.entries(fields).forEach(([key, value]) => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = key;
        input.value = value;
        form.appendChild(input);
    });

    document.body.appendChild(form);
    form.submit();
}
</script>

<?php include 'includes/footer.php'; ?>
