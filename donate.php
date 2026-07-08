<?php include 'includes/header.php' ?>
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
                <img src="assets\images\about\d.png" alt="Support My Home Organization">
            </div>
        </div>

        <div class="payment-card-wrapper">
            <div class="payment-card">

                <div class="card-content">

                    <h2 class="card-title">Payment Details</h2>

                    <div class="accent-line"></div>

                    <form id="svma-donation-form">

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

                    </form>

                </div>

                <div class="card-footer">

                    <div class="trust-icons">

                        <img src="assets/images/logos/r.jpg">

                    </div>

                    <button type="submit" form="svma-donation-form" class="pay-submit-btn btn-primary">

                        Donate Now
                        <i class="fas fa-arrow-right"></i>

                    </button>

                </div>

            </div>
        </div>

    </div>
</section>

<style>
    .checkout-wrapper {
        font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        min-height: 100vh;
        display: flex;
        align-items: center;
        position: relative;
        background-color: #ffffff;
        overflow: hidden;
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
        padding: 60px 0;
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
        line-height: 1.6;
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
        border-radius: 4px;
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
    }

    .form-row label {
        flex: 0 0 130px;
        font-size: 14px;
        color: #555;
    }

    .form-row input {
        flex: 1;
        border: 1px solid #eeeeee;
        border-radius: 2px;
        padding: 10px 12px;
        font-size: 14px;
        background: #fff;
        outline: none;
    }

    .form-row input:focus {
        border-color: #0e913d;
    }

    .card-footer {
        display: flex;
        background: #fdfdfd;
        align-items: center;
        border-top: 1px solid #f5f5f5;
    }

    .trust-icons {
        flex: 1.2;
        padding: 0 20px;
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .trust-icons img {
        height: 16px;
        filter: grayscale(1);
        opacity: 0.6;
    }

    .pay-submit-btn {
        flex: 1;
        background: #0e913d !important;
        border: none;
        color: #fff;
        padding: 14px 10px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    @media (max-width: 991px) {

        .checkout-container {
            flex-direction: column;
        }

        .checkout-wrapper::after {
            display: none;
        }

        .product-details {
            padding-right: 0;
            margin-bottom: 40px;
        }

        .payment-card-wrapper {
            min-width: 100%;
        }

    }

    input[type=number] {
        color: #000;
        background-color: #FFFFFF2E;
    }
</style>
<?php include 'includes/footer.php' ?>