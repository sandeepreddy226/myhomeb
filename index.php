<?php
include 'includes/header.php';
require_once 'includes/frontend-data.php';

// Fetch Banners from database
$homeBanners = mh_fetch_all(
    "SELECT * FROM banners WHERE is_active = 1 ORDER BY sort_order ASC, created_at DESC"
);

// If no banners in database, use default banners
if (empty($homeBanners)) {
    $homeBanners = [
        [
            'title' => 'Together We Build Hope',
            'sub_title' => 'People Helping People',
            'caption' => 'Join us in supporting children, caring for the elderly, providing nutritious meals, and creating brighter futures through education, compassion, and community service.',
            'button_text' => 'Donate Now',
            'button_url' => 'donate.php',
            'image' => 'assets/images/hero/h1.png'
        ],
        [
            'title' => 'Caring Hearts Changing Lives',
            'sub_title' => 'Changing Lives Every Day',
            'caption' => 'Every act of kindness creates lasting change. Together we provide care, education, food assistance, and hope to individuals and families in need.',
            'button_text' => 'Become a Volunteer',
            'button_url' => 'volunteer.php',
            'image' => 'assets/images/hero/h2.png'
        ],
        [
            'title' => 'Inspire Hope Transform Lives',
            'sub_title' => 'Together We Can Make a Difference',
            'caption' => 'Your generosity helps provide shelter, food, education, and care for children and elderly people while strengthening communities through compassion and service.',
            'button_text' => 'Get Involved',
            'button_url' => 'contact.php',
            'image' => 'assets/images/hero/h3.png'
        ]
    ];
}

$homeEvents = mh_fetch_all(
    "SELECT * FROM events WHERE status = 1 AND is_featured = 1 ORDER BY sort_order ASC, event_date DESC LIMIT 8"
);
$homeActivities = mh_fetch_all(
    "SELECT * FROM activities WHERE status = 1 AND is_featured = 1 ORDER BY sort_order ASC, created_at DESC LIMIT 8"
);
$homeGallery = mh_fetch_all(
    "SELECT * FROM gallery_images WHERE show_on_home = 1 ORDER BY sort_order ASC, created_at DESC LIMIT 12"
);
$testimonials = mh_fetch_all(
    "SELECT * FROM testimonials WHERE is_active = 1 ORDER BY sort_order ASC, created_at DESC"
);
?>

<!-- Main Slider Two Start -->
<section class="main-slider-two">
    <div class="main-slider-two__carousel owl-carousel owl-theme">

        <?php foreach ($homeBanners as $banner): ?>
        <div class="item">
            <div class="main-slider-two__bg" style="background-image: url(<?php 
                if (!empty($banner['image'])) {
                    if (strpos($banner['image'], 'assets/') === 0 || strpos($banner['image'], 'http') === 0) {
                        echo $banner['image'];
                    } else {
                        echo 'uploads/banners/' . $banner['image'];
                    }
                } else {
                    echo 'assets/images/hero/h1.png';
                }
            ?>);">
            </div>
            <div class="main-slider-two__overly"></div>

            <div class="container">
                <div class="main-slider-two__content">
                    <?php if (!empty($banner['sub_title'])): ?>
                    <div class="main-slider-two__sub-title-box">
                        <div class="main-slider-two__sub-title-shape"></div>
                        <p class="main-slider-two__sub-title"><?php echo htmlspecialchars($banner['sub_title']); ?></p>
                    </div>
                    <?php endif; ?>

                    <h2 class="main-slider-two__title">
                        <?php 
                        $title = $banner['title'] ?? 'Together We Build Hope';
                        $title_parts = explode(' ', $title, 2);
                        if (count($title_parts) > 1) {
                            echo $title_parts[0] . ' <span>' . $title_parts[1] . '</span>';
                        } else {
                            echo $title;
                        }
                        ?>
                    </h2>

                    <?php if (!empty($banner['caption'])): ?>
                    <p class="main-slider-two__text">
                        <?php echo htmlspecialchars($banner['caption']); ?>
                    </p>
                    <?php endif; ?>

                    <?php if (!empty($banner['button_text']) && !empty($banner['button_url'])): ?>
                    <div class="main-slider-two__btn-box">
                        <div class="main-slider-two__btn">
                            <a href="<?php echo htmlspecialchars($banner['button_url']); ?>" class="thm-btn">
                                <span class="thm-btn-text"><?php echo htmlspecialchars($banner['button_text']); ?></span>
                                <span class="thm-btn-icon-box">
                                    <i class="fas fa-arrow-right"></i>
                                </span>
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
        <?php endforeach; ?>

    </div>
</section>
<!--Main Two Slider End -->

<section class="about-one">
    <div class="container">
        <div class="row">

            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="300ms">
                <div class="about-one__left">

                    <div class="section-title text-left sec-title-animation animation-style2">
                        <div class="section-title__tagline-box">
                            <span class="section-title__tagline">About Us</span>
                        </div>

                        <h2 class="section-title__title title-animation">
                            Building Hope Through <br>
                            Compassion &amp; Community
                        </h2>
                    </div>

                    <p class="about-one__text">
                        For the past ten years, we have been dedicated to serving humanity—both formally and
                        informally—with one simple purpose: to help those who need it most. Our journey has included
                        supporting homeless individuals, orphaned children, elderly people in old-age homes, widows, and
                        many others facing hardship, without expecting anything in return.

                        Today, we are taking this mission forward by bringing our service into the digital era through
                        <strong>My Home Organization</strong>. Our goal is to identify genuinely needy individuals and
                        extend timely support with compassion, dignity, and transparency.

                        The name <strong>"My Home"</strong> was chosen with a special meaning. It is for everyone who
                        has ever felt, <strong>"I have no home"</strong> or <strong>"I have no one."</strong> We want
                        every person to know that they are not alone—that they always have a place where they are cared
                        for, valued, and supported.

                        <strong>You are never alone. My Home will always stand by your side. That is our
                            promise.</strong>
                    </p>

                    <div class="about-one__btn-and-contact-box">

                        <div class="about-one__btn-box">
                            <a href="about.php" class="thm-btn">
                                <span class="thm-btn-text">Know More</span>
                                <span class="thm-btn-icon-box">
                                    <i class="fas fa-arrow-right"></i>
                                </span>
                            </a>
                        </div>



                    </div>

                </div>
            </div>

            <div class="col-xl-6 wow slideInRight" data-wow-delay="100ms" data-wow-duration="2500ms">

                <div class="about-one__right">

                    <div class="about-one__img-box">

                        <div class="about-one__img">
                            <img src="assets/images/about/abt.png" alt="Children Education">
                        </div>

                        <div class="about-one__img-2">
                            <img src="assets/images/about/abt1.png" alt="Community Support">
                        </div>

                        <!-- <div class="about-one__found-box-inner">

                            <div class="about-one__found-box">

                                <div class="about-one__found-icon">
                                    <span class="icon-fund-raising"></span>
                                </div>

                                <h5 class="about-one__found-title">
                                    Supporting Over <br>
                                    <span class="odometer" data-count="10">00</span>K+
                                    Lives
                                </h5>

                            </div>

                        </div> -->



                    </div>

                </div>

            </div>

        </div>
    </div>
</section>


<!-- Events Section -->
<section class="causes-one mt-5">
    <div class="causes-one__shape-1 float-bob-y">
        <img src="assets/images/shapes/causes-one-shape-1.png" alt="">
    </div>
    <div class="container">
        <div class="section-title text-center sec-title-animation animation-style1">
            <div class="section-title__tagline-box">
                <span class="section-title__tagline">Our Events</span>
            </div>
            <h2 class="section-title__title title-animation">
                Creating Impact Through <br>
                <span>Community Events</span>
            </h2>
        </div>
        <div class="causes-one__carousel owl-theme owl-carousel">
            <?php if (!empty($homeEvents)): ?>
                <?php foreach ($homeEvents as $event): ?>
                <div class="item">
                    <div class="causes-one__single causes-one__single-<?php echo $event['id'] % 4 + 1; ?>">
                        <div class="causes-one__arrow">
                            <a href="event-details.php?id=<?php echo $event['id']; ?>"><span class="icon-right-arrow"></span></a>
                        </div>
                        <div class="causes-one__img-box">
                            <div class="causes-one__img">
                                <img src="<?php 
                                    if (!empty($event['image'])) {
                                        if (strpos($event['image'], 'assets/') === 0 || strpos($event['image'], 'http') === 0) {
                                            echo $event['image'];
                                        } else {
                                            echo 'uploads/events/' . $event['image'];
                                        }
                                    } else {
                                        echo 'assets/images/events/1.png';
                                    }
                                ?>" alt="<?php echo htmlspecialchars($event['event_title']); ?>">
                            </div>
                            <div class="causes-one__tag">
                                <span><?php echo htmlspecialchars($event['event_category']); ?></span>
                            </div>
                        </div>
                        <div class="causes-one__content">
                            <h3 class="causes-one__title">
                                <a href="event-details.php?id=<?php echo $event['id']; ?>"><?php echo htmlspecialchars($event['event_title']); ?></a>
                            </h3>
                            <p class="causes-one__text">
                                <?php echo htmlspecialchars($event['short_description'] ?? $event['description']); ?>
                            </p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Default events if none in database -->
                <div class="item">
                    <div class="causes-one__single causes-one__single-4">
                        <div class="causes-one__arrow">
                            <a href="event-details.php"><span class="icon-right-arrow"></span></a>
                        </div>
                        <div class="causes-one__img-box">
                            <div class="causes-one__img"><img src="assets/images/events/1.png" alt=""></div>
                            <div class="causes-one__tag"><span>Health Camp</span></div>
                        </div>
                        <div class="causes-one__content">
                            <h3 class="causes-one__title"><a href="event-details.php">Free Medical Camp</a></h3>
                            <p class="causes-one__text">Providing free health check-ups, medicines, and consultations for underserved communities.</p>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="causes-one__single causes-one__single-5">
                        <div class="causes-one__arrow">
                            <a href="event-details.php"><span class="icon-right-arrow"></span></a>
                        </div>
                        <div class="causes-one__img-box">
                            <div class="causes-one__img"><img src="assets/images/events/2.png" alt=""></div>
                            <div class="causes-one__tag"><span>Blood Donation</span></div>
                        </div>
                        <div class="causes-one__content">
                            <h3 class="causes-one__title"><a href="event-details.php">Blood Donation Camp</a></h3>
                            <p class="causes-one__text">Encouraging voluntary blood donation to support hospitals and emergency patients.</p>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="causes-one__single">
                        <div class="causes-one__arrow">
                            <a href="event-details.php"><span class="icon-right-arrow"></span></a>
                        </div>
                        <div class="causes-one__img-box">
                            <div class="causes-one__img"><img src="assets/images/events/4.png" alt=""></div>
                            <div class="causes-one__tag"><span>Awareness</span></div>
                        </div>
                        <div class="causes-one__content">
                            <h3 class="causes-one__title"><a href="event-details.php">Community Awareness Program</a></h3>
                            <p class="causes-one__text">Educating communities about health, hygiene, education, and social responsibility.</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Counter Section -->
<section class="counter-one">
    <div class="counter-one__bg-color">
        <div class="counter-one__bg" style="background-image: url(assets/images/backgrounds/counter-one-bg.jpg);"></div>
    </div>
    <div class="container">
        <div class="counter-one__inner">
            <ul class="counter-one__count-list list-unstyled">
                <li class="wow fadeInLeft" data-wow-delay="100ms">
                    <div class="counter-one__single">
                        <div class="counter-one__single-shape"></div>
                        <div class="counter-one__icon-inner">
                            <div class="counter-one__icon"><i class="fas fa-child"></i></div>
                        </div>
                        <div class="counter-one__content count-box">
                            <h3 class="counter-one__count"><span class="count-text" data-stop="5000" data-speed="1500">0</span>+</h3>
                            <p class="counter-one__text">Children Supported</p>
                        </div>
                    </div>
                </li>
                <li class="wow fadeInLeft" data-wow-delay="200ms">
                    <div class="counter-one__single">
                        <div class="counter-one__single-shape"></div>
                        <div class="counter-one__icon-inner">
                            <div class="counter-one__icon"><i class="fas fa-utensils"></i></div>
                        </div>
                        <div class="counter-one__content count-box">
                            <h3 class="counter-one__count"><span class="count-text" data-stop="25000" data-speed="1500">0</span>+</h3>
                            <p class="counter-one__text">Meals Distributed</p>
                        </div>
                    </div>
                </li>
                <li class="wow fadeInRight" data-wow-delay="300ms">
                    <div class="counter-one__single">
                        <div class="counter-one__single-shape"></div>
                        <div class="counter-one__icon-inner">
                            <div class="counter-one__icon"><i class="fas fa-hands-helping"></i></div>
                        </div>
                        <div class="counter-one__content count-box">
                            <h3 class="counter-one__count"><span class="count-text" data-stop="500" data-speed="1500">0</span>+</h3>
                            <p class="counter-one__text">Active Volunteers</p>
                        </div>
                    </div>
                </li>
                <li class="wow fadeInRight" data-wow-delay="400ms">
                    <div class="counter-one__single">
                        <div class="counter-one__icon-inner">
                            <div class="counter-one__icon"><i class="fas fa-users"></i></div>
                        </div>
                        <div class="counter-one__content count-box">
                            <h3 class="counter-one__count"><span class="count-text" data-stop="100" data-speed="1500">0</span>+</h3>
                            <p class="counter-one__text">Community Programs</p>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</section>

<!-- Activities Section -->
<section class="causes-one mt-5">
    <div class="causes-one__shape-1 float-bob-y">
        <img src="assets/images/shapes/causes-one-shape-1.png" alt="">
    </div>
    <div class="container">
        <div class="section-title text-center sec-title-animation animation-style1">
            <div class="section-title__tagline-box">
                <span class="section-title__tagline">Our Activities</span>
            </div>
            <h2 class="section-title__title title-animation">
                Transforming Lives<br> Through
                <span>Daily Service</span>
            </h2>
        </div>
        <div class="causes-one__carousel owl-theme owl-carousel">
            <?php if (!empty($homeActivities)): ?>
                <?php foreach ($homeActivities as $activity): ?>
                <div class="item">
                    <div class="causes-one__single causes-one__single-<?php echo $activity['id'] % 3 + 1; ?>">
                        <div class="causes-one__arrow">
                            <a href="activities-details.php?id=<?php echo $activity['id']; ?>"><span class="icon-right-arrow"></span></a>
                        </div>
                        <div class="causes-one__img-box">
                            <div class="causes-one__img">
                                <img src="<?php 
                                    if (!empty($activity['image'])) {
                                        if (strpos($activity['image'], 'assets/') === 0 || strpos($activity['image'], 'http') === 0) {
                                            echo $activity['image'];
                                        } else {
                                            echo 'uploads/activities/' . $activity['image'];
                                        }
                                    } else {
                                        echo 'assets/images/activities/1.png';
                                    }
                                ?>" alt="<?php echo htmlspecialchars($activity['activity_title']); ?>">
                            </div>
                            <div class="causes-one__tag">
                                <span><?php echo htmlspecialchars($activity['activity_category']); ?></span>
                            </div>
                        </div>
                        <div class="causes-one__content">
                            <h3 class="causes-one__title">
                                <a href="activities-details.php?id=<?php echo $activity['id']; ?>"><?php echo htmlspecialchars($activity['activity_title']); ?></a>
                            </h3>
                            <p class="causes-one__text">
                                <?php echo htmlspecialchars($activity['short_description'] ?? $activity['description']); ?>
                            </p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Default activities if none in database -->
                <div class="item">
                    <div class="causes-one__single">
                        <div class="causes-one__arrow">
                            <a href="activities-details.php"><span class="icon-right-arrow"></span></a>
                        </div>
                        <div class="causes-one__img-box">
                            <div class="causes-one__img"><img src="assets/images/activities/1.png" alt=""></div>
                            <div class="causes-one__tag"><span>Education</span></div>
                        </div>
                        <div class="causes-one__content">
                            <h3 class="causes-one__title"><a href="activity-details.php">Children's Education Support</a></h3>
                            <p class="causes-one__text">Providing school supplies, uniforms, books, and educational support to underprivileged children.</p>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="causes-one__single causes-one__single-2">
                        <div class="causes-one__arrow">
                            <a href="activities-details.php"><span class="icon-right-arrow"></span></a>
                        </div>
                        <div class="causes-one__img-box">
                            <div class="causes-one__img"><img src="assets/images/activities/2.png" alt=""></div>
                            <div class="causes-one__tag"><span>Food Support</span></div>
                        </div>
                        <div class="causes-one__content">
                            <h3 class="causes-one__title"><a href="activity-details.php">Food Distribution</a></h3>
                            <p class="causes-one__text">Serving nutritious meals and essential groceries to homeless individuals and needy families.</p>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="causes-one__single causes-one__single-3">
                        <div class="causes-one__arrow">
                            <a href="activities-details.php"><span class="icon-right-arrow"></span></a>
                        </div>
                        <div class="causes-one__img-box">
                            <div class="causes-one__img"><img src="assets/images/activities/3.png" alt=""></div>
                            <div class="causes-one__tag"><span>Elder Care</span></div>
                        </div>
                        <div class="causes-one__content">
                            <h3 class="causes-one__title"><a href="activity-details.php">Senior Citizen Care</a></h3>
                            <p class="causes-one__text">Providing food, clothing, daily essentials, and compassionate care for elderly people.</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="why-choose-one">
    <div class="container">
        <div class="section-title text-center sec-title-animation animation-style1">
            <div class="section-title__tagline-box">
                <span class="section-title__tagline">WHY CHOOSE US</span>
            </div>
            <h2 class="section-title__title title-animation">Building Hope Through
                <br>
                <span>Compassion & Care</span>
            </h2>
        </div>
        <ul class="row list-unstyled">
            <li class="col-xl-6 col-lg-6 wow fadeInLeft" data-wow-delay="100ms">
                <div class="why-choose-one__single">
                    <div class="why-choose-one__single-bg" style="background-image: url(assets/images/about/y.png);"></div>
                    <div class="why-choose-one__icon-inner">
                        <div class="why-choose-one__icon"><span class="icon-fund-raising"></span></div>
                    </div>
                    <div class="why-choose-one__content">
                        <h3 class="why-choose-one__title">Dedicated Community Support</h3>
                        <p class="why-choose-one__text">We provide food assistance, education, and essential care to children, elderly people, and families in need with compassion and dignity.</p>
                    </div>
                </div>
            </li>
            <li class="col-xl-6 col-lg-6 wow fadeInRight" data-wow-delay="200ms">
                <div class="why-choose-one__single">
                    <div class="why-choose-one__single-bg" style="background-image: url(assets/images/about/y1.png);"></div>
                    <div class="why-choose-one__icon-inner">
                        <div class="why-choose-one__icon"><span class="icon-charity"></span></div>
                    </div>
                    <div class="why-choose-one__content">
                        <h3 class="why-choose-one__title">Transparent & Trusted Service</h3>
                        <p class="why-choose-one__text">Every contribution is used responsibly to create meaningful impact and improve lives within our communities.</p>
                    </div>
                </div>
            </li>
            <li class="col-xl-6 col-lg-6 wow fadeInLeft" data-wow-delay="300ms">
                <div class="why-choose-one__single">
                    <div class="why-choose-one__single-bg" style="background-image: url(assets/images/about/y3.png);"></div>
                    <div class="why-choose-one__icon-inner">
                        <div class="why-choose-one__icon"><span class="icon-helping-hand"></span></div>
                    </div>
                    <div class="why-choose-one__content">
                        <h3 class="why-choose-one__title">Compassionate Volunteers</h3>
                        <p class="why-choose-one__text">Our dedicated volunteers work with kindness and commitment to bring hope, dignity, and positive change.</p>
                    </div>
                </div>
            </li>
            <li class="col-xl-6 col-lg-6 wow fadeInRight" data-wow-delay="400ms">
                <div class="why-choose-one__single">
                    <div class="why-choose-one__single-bg" style="background-image: url(assets/images/about/y4.png);"></div>
                    <div class="why-choose-one__icon-inner">
                        <div class="why-choose-one__icon"><span class="icon-protection"></span></div>
                    </div>
                    <div class="why-choose-one__content">
                        <h3 class="why-choose-one__title">Creating Lasting Impact</h3>
                        <p class="why-choose-one__text">Together we empower communities through education, food support, elderly care, and sustainable initiatives.</p>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</section>


<section class="donate-two">
    <div class="container">

        <div class="donate-two__wrap">
            <div class="donate-two__wrap-bg">
                <div class="donate-two__bg" style="background-image: url(assets/images/backgrounds/donate-two-bg.jpg);">
                </div>
            </div>
            <div class="donate-two__img-1 float-bob-y">
                <img src="assets/images/resources/donate-two-img-1.png" alt="">
            </div>
            <div class="row">
                <div class="col-xl-6 col-lg-6">
                    <h3 class="donate-two__left-title">Support Our Cause</h3>

                    <p class="donate-two__text">
                        Your donation helps us provide education, food, medical care, and support for people in need.
                    </p>

                    <ul class="donate-two__list list-unstyled">
                        <li><i class="fa fa-check-circle"></i> Support children's education</li>
                        <li><i class="fa fa-check-circle"></i> Provide meals for needy families</li>
                        <li><i class="fa fa-check-circle"></i> Care for elderly people</li>
                        <li><i class="fa fa-check-circle"></i> Medical and emergency assistance</li>
                    </ul>

                    <p class="donate-two__bottom-text">
                        Every donation, big or small, brings hope and creates a positive impact.
                    </p>

                    <div class="donate-two__btn-box">
                        <a href="donate.php" class="thm-btn">
                            <span class="thm-btn-text">Donate Now</span>
                            <span class="thm-btn-icon-box">
                                <i class="fas fa-arrow-right"></i>
                            </span>
                        </a>
                    </div>
                    <style>
                        .donate-two__text {
                            margin: 10px 0;
                            color: #666;
                            line-height: 30px;
                        }

                        .donate-two__list {
                            margin: 15px 0;
                        }

                        .donate-two__list li {
                            margin-bottom: 15px;
                            color: #1f2937;
                            font-size: 16px;
                        }

                        .donate-two__list li i {
                            color: var(--helpest-base);
                            margin-right: 10px;
                        }

                        .donate-two__bottom-text {
                            margin: 15px 0 30px;
                            font-weight: 500;
                            color: #444;
                        }
                    </style>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Testimonials Section -->
<section class="testimonial-three">
    <div class="container">
        <div class="section-title text-left sec-title-animation animation-style2">
            <div class="section-title__tagline-box">
                <span class="section-title__tagline">Testimonials</span>
            </div>
            <h2 class="section-title__title title-animation">What People Say
                <br>
                <span>About Us</span>
            </h2>
        </div>
        <div class="testimonial-three__carousel owl-theme owl-carousel">
            <?php if (!empty($testimonials)): ?>
                <?php foreach ($testimonials as $testimonial): ?>
                <div class="item">
                    <div class="testimonial-three__single testimonial-three__single-<?php echo $testimonial['id'] % 4 + 1; ?>">
                        <div class="testimonial-three__client-info">
                            <div class="testimonial-three__img">
                                <img src="<?php 
                                    if (!empty($testimonial['image'])) {
                                        if (strpos($testimonial['image'], 'assets/') === 0 || strpos($testimonial['image'], 'http') === 0) {
                                            echo $testimonial['image'];
                                        } else {
                                            echo 'uploads/testimonials/' . $testimonial['image'];
                                        }
                                    } else {
                                        echo 'assets/images/testimonial/1.png';
                                    }
                                ?>" alt="<?php echo htmlspecialchars($testimonial['name']); ?>">
                            </div>
                            <div class="testimonial-three__content">
                                <h4 class="testimonial-three__client-name"><?php echo htmlspecialchars($testimonial['name']); ?></h4>
                                <?php if (!empty($testimonial['designation'])): ?>
                                    <p class="testimonial-three__client-designation"><?php echo htmlspecialchars($testimonial['designation']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <p class="testimonial-three__text"><?php echo htmlspecialchars($testimonial['testimonial_text']); ?></p>
                        <div class="testimonial-three__rating">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span class="icon-star" style="color: <?php echo $i <= $testimonial['rating'] ? '#f59e0b' : '#d1d5db'; ?>;"></span>
                            <?php endfor; ?>
                        </div>
                        <div class="testimonial-three__quote">
                            <span class="icon-quote"></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Default testimonials if none in database -->
                <div class="item">
                    <div class="testimonial-three__single">
                        <div class="testimonial-three__client-info">
                            <div class="testimonial-three__img"><img src="assets/images/testimonial/1.png" alt=""></div>
                            <div class="testimonial-three__content">
                                <h4 class="testimonial-three__client-name">Ramesh Kumar</h4>
                            </div>
                        </div>
                        <p class="testimonial-three__text">Volunteering with My Home Organization has been a truly rewarding experience. Every initiative creates hope and brings smiles to countless lives.</p>
                        <div class="testimonial-three__rating">
                            <span class="icon-star"></span><span class="icon-star"></span><span class="icon-star"></span><span class="icon-star"></span><span class="icon-star"></span>
                        </div>
                        <div class="testimonial-three__quote"><span class="icon-quote"></span></div>
                    </div>
                </div>
                <div class="item">
                    <div class="testimonial-three__single testimonial-three__single-2">
                        <div class="testimonial-three__client-info">
                            <div class="testimonial-three__img"><img src="assets/images/testimonial/2.png" alt=""></div>
                            <div class="testimonial-three__content">
                                <h4 class="testimonial-three__client-name">Priya Sharma</h4>
                            </div>
                        </div>
                        <p class="testimonial-three__text">I appreciate the organization's transparency and commitment. Every contribution reaches people who genuinely need support and care.</p>
                        <div class="testimonial-three__rating">
                            <span class="icon-star"></span><span class="icon-star"></span><span class="icon-star"></span><span class="icon-star"></span><span class="icon-star"></span>
                        </div>
                        <div class="testimonial-three__quote"><span class="icon-quote"></span></div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section class="gallery-one">
    <div class="gallery-one__carousel owl-theme owl-carousel">
        <?php if (!empty($homeGallery)): ?>
            <?php foreach ($homeGallery as $image): ?>
            <div class="item">
                <div class="gallery-one__single">
                    <div class="gallery-one__img">
                        <img src="<?php 
                            if (!empty($image['image_path'])) {
                                if (strpos($image['image_path'], 'assets/') === 0 || strpos($image['image_path'], 'http') === 0) {
                                    echo $image['image_path'];
                                } else {
                                    echo 'uploads/gallery/' . $image['image_path'];
                                }
                            } else {
                                echo 'assets/images/gallery/1.png';
                            }
                        ?>" alt="Gallery image">
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <!-- Default gallery images if none in database -->
            <div class="item">
                <div class="gallery-one__single">
                    <div class="gallery-one__img"><img src="assets/images/gallery/1.png" alt=""></div>
                </div>
            </div>
            <div class="item">
                <div class="gallery-one__single">
                    <div class="gallery-one__img"><img src="assets/images/gallery/2.png" alt=""></div>
                </div>
            </div>
            <div class="item">
                <div class="gallery-one__single">
                    <div class="gallery-one__img"><img src="assets/images/gallery/3.png" alt=""></div>
                </div>
            </div>
            <div class="item">
                <div class="gallery-one__single">
                    <div class="gallery-one__img"><img src="assets/images/gallery/4.png" alt=""></div>
                </div>
            </div>
            <div class="item">
                <div class="gallery-one__single">
                    <div class="gallery-one__img"><img src="assets/images/gallery/5.png" alt=""></div>
                </div>
            </div>
            <div class="item">
                <div class="gallery-one__single">
                    <div class="gallery-one__img"><img src="assets/images/gallery/6.png" alt=""></div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>