<?php
require_once 'includes/frontend-data.php';

$contactErrors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && ($_POST['contact_form'] ?? '') === '1') {
    $firstName = trim((string) ($_POST['first_name'] ?? ''));
    $lastName = trim((string) ($_POST['last_name'] ?? ''));
    $name = trim($firstName . ' ' . $lastName);
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));
    $subject = trim((string) ($_POST['subject'] ?? 'Contact Us Enquiry'));

    if ($name === '') {
        $contactErrors[] = 'Please enter your name.';
    }

    if ($phone === '') {
        $contactErrors[] = 'Please enter your mobile number.';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $contactErrors[] = 'Please enter a valid email address.';
    }

    if ($message === '') {
        $contactErrors[] = 'Please enter your message.';
    }

    if (empty($contactErrors)) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO contact_messages (name, email, phone, subject, message, is_read, created_at)
                VALUES (?, ?, ?, ?, ?, 0, NOW())
            ");
            $stmt->execute([$name, $email, $phone, $subject, $message]);
            bhcr_set_flash('public_contact', 'success', 'Thank you. Your message has been sent successfully.');
            header('Location: contact.php');
            exit;
        } catch (Throwable $e) {
            $contactErrors[] = 'Sorry, we could not send your message right now. Please try again.';
        }
    }

    if (!empty($contactErrors)) {
        bhcr_set_flash('public_contact', 'error', implode(' ', $contactErrors));
    }
}

$contactFlash = bhcr_get_flash('public_contact');
$contactPhones = mh_phone_items(mh_setting('phone'));
$contactEmail = mh_setting('email');
$contactAddress = mh_setting('address');
$contactMap = mh_setting('google_map_link');

include 'includes/header.php';
?>

<!--Page Header Start-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/cbg.png);">
    </div>


    <div class="container">
        <div class="page-header__inner">
            <h2>Contact Us</h2>
            <div class="thm-breadcrumb__box">
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="index.php">Home</a></li>
                    <li><span class="fas fa-angle-right"></span></li>
                    <li>Contact Us</li>
                </ul>
            </div>
        </div>
    </div>
</section>
<!--Page Header End-->

<!-- Font & Icon Imports (Paste these in your <head> or at the top of your file) -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* Scope styling to this specific container to avoid messing up your other site styles */
    .expert-contact-section {
        max-width: 1200px;
        margin: 40px auto;
        display: flex;
        gap: 20px;
        font-family: 'Poppins', sans-serif;
        align-items: stretch;
    }

    .expert-contact-section * {
        box-sizing: border-box;
    }

    /* Common Header Style */
    .expert-card-header {
        background-color: var(--helpest-base);
        ;
        color: #ffffff;
        text-align: center;
        padding: 18px;
        font-size: 22px;
        font-weight: 600;
    }

    /* --- LEFT SIDE: INFO BOXES --- */
    .expert-info-side {
        flex: 1;
        background-color: #ffffff;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        border: 1px solid #eee;
    }

    .expert-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
    }

    .expert-info-box {
        padding: 45px 20px;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    /* THE CROSS BORDER LOGIC */
    .expert-info-box:nth-child(odd) {
        border-right: 1px solid #e5e5e5;
    }

    .expert-info-box:nth-child(-n+2) {
        border-bottom: 1px solid #e5e5e5;
    }

    .expert-info-box i {
        font-size: 30px;
        color: var(--helpest-base);
        margin-bottom: 15px;
    }

    .expert-info-box h3 {
        font-size: 19px;
        color: var(--helpest-base);
        margin-bottom: 8px;
        font-weight: 600;
    }

    .expert-info-box p {
        font-size: 14px;
        color: #555;
        line-height: 1.5;
        margin: 0;
    }

    /* --- RIGHT SIDE: FORM --- */
    .expert-form-side {
        flex: 1;
        background-color: #e9ecef;
        /* Matching the light grey in image */
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        border: 1px solid #ddd;
    }

    .expert-form-padding {
        padding: 30px;
    }

    .expert-form-row {
        display: flex;
        gap: 15px;
        margin-bottom: 15px;
    }

    .expert-input-group {
        position: relative;
        flex: 1;
    }

    /* Icons inside inputs */
    .expert-input-group i {
        position: absolute;
        left: 12px;
        top: 17px;
        color: #444;
        font-size: 14px;
    }

    .expert-input-group input,
    .expert-input-group textarea {
        width: 100%;
        padding: 11px 12px 11px 35px;
        border: 1px solid #ccc;
        border-radius: 3px;
        font-size: 14px;
        outline: none;
        background-color: #ffffff;
    }

    .expert-input-group textarea {
        padding-left: 12px;
        resize: vertical;
        min-height: 120px;
    }

    .expert-submit-btn {
        background-color: var(--helpest-base);
        color: #ffffff;
        border: none;
        padding: 12px 40px;
        font-size: 16px;
        font-weight: 500;
        border-radius: 4px;
        cursor: pointer;
        display: block;
        margin: 20px auto 0;
        transition: background 0.3s ease;
    }

    .expert-submit-btn:hover {
        background-color: #121e36;
    }

    .expert-submit-btn i {
        margin-left: 10px;
        font-size: 14px;
    }

    /* Responsive adjustments */
    @media (max-width: 900px) {
        .expert-contact-section {
            flex-direction: column;
        }
    }

    @media (max-width: 500px) {
        .expert-info-grid {
            grid-template-columns: 1fr;
        }

        .expert-info-box:nth-child(odd) {
            border-right: none;
        }

        .expert-info-box {
            border-bottom: 1px solid #e5e5e5;
        }

        .expert-info-box:last-child {
            border-bottom: none;
        }

        .expert-form-row {
            flex-direction: column;
        }
    }
</style>

<div class="expert-contact-section">

    <!-- Left: Info Side -->
    <div class="expert-info-side">
        <div class="expert-card-header">Get In Touch With Us Now!</div>
        <div class="expert-info-grid">
            <div class="expert-info-box">
                <i class="fas fa-phone-alt"></i>
                <h3>Phone Number</h3>
                <p>
                    <?php foreach ($contactPhones as $index => $phone): ?>
                        <?php echo $index > 0 ? ', ' : ''; ?><a href="tel:<?php echo mh_esc($phone['href']); ?>"><?php echo mh_esc($phone['label']); ?></a><?php echo $index === 1 ? '<br>' : ''; ?>
                    <?php endforeach; ?>
                </p>
            </div>
            <div class="expert-info-box">
                <i class="fas fa-envelope"></i>
                <h3>Email</h3>

                <p>
                    <a href="mailto:<?php echo mh_esc($contactEmail); ?>">
                        <?php echo mh_esc($contactEmail); ?>
                    </a>
                </p>
            </div>
            <div class="expert-info-box">
                <i class="fas fa-map-marker-alt"></i>
                <h3>Location</h3>
                <p>
                    <?php echo nl2br(mh_esc($contactAddress)); ?>
                </p>
            </div>
            <div class="expert-info-box">
                <i class="fas fa-clock"></i>
                <h3>Working Hours</h3>
                <p>Monday To Saturday</p>
                <p>09:00 AM To 06:00 PM</p>
            </div>
        </div>
    </div>

    <!-- Right: Form Side -->
    <div class="expert-form-side">
        <div class="expert-card-header">Contact Us</div>
        <div class="expert-form-padding">
            <?php if ($contactFlash): ?>
                <div class="alert alert-<?php echo ($contactFlash['type'] ?? '') === 'success' ? 'success' : 'danger'; ?>" role="alert">
                    <?php echo mh_esc($contactFlash['message'] ?? ''); ?>
                </div>
            <?php endif; ?>

            <form action="contact.php" method="post">
                <input type="hidden" name="contact_form" value="1">
                <input type="hidden" name="subject" value="Contact Us Enquiry">
                <div class="expert-form-row">
                    <div class="expert-input-group">
                        <i class="fas fa-user"></i>
                        <input type="text" name="first_name" placeholder="First Name *" required>
                    </div>
                    <div class="expert-input-group">
                        <i class="fas fa-user"></i>
                        <input type="text" name="last_name" placeholder="Last Name">
                    </div>
                </div>

                <div class="expert-form-row">
                    <div class="expert-input-group">
                        <i class="fas fa-mobile-alt"></i>
                        <input type="text" name="phone" placeholder="Mobile No *" required>
                    </div>
                    <div class="expert-input-group">
                        <i class="fas fa-envelope"></i>
                        <input type="email" name="email" placeholder="Email ID *" required>
                    </div>
                </div>

                <div class="expert-input-group">
                    <textarea name="message" placeholder="Message" required></textarea>
                </div>

                <button type="submit" class="expert-submit-btn">
                    Submit <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>

</div>

<!--Contact Three Start-->
<section class="contact-three">
    <div class="container-fluid" style="padding: 0;">
        <div class="row">
            <div class="col-xl-12">
                <div class="contact-three__left">
                    <iframe
                        src="<?php echo mh_esc($contactMap); ?>"
                        width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>
<!--Contact Three End-->
<?php include 'includes/footer.php' ?>
