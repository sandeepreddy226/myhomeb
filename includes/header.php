<?php
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);
}

if (!defined('BASE_URL')) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    $basePath = rtrim($scriptDir, '/');
    $basePath = $basePath === '.' ? '' : $basePath;

    foreach (['/admin', '/login'] as $entryPath) {
        $entryPos = strpos($basePath, $entryPath);
        if ($entryPos !== false) {
            $basePath = substr($basePath, 0, $entryPos);
            break;
        }
    }

    define('BASE_URL', $protocol . '://' . $host . ($basePath ? $basePath : '') . '/');
}

require_once __DIR__ . '/frontend-data.php';

$siteUrl = rtrim(BASE_URL, '/');
$siteSettings = mh_site_settings();
$siteName = mh_setting('site_name');
$siteDescription = mh_setting('site_description');
$siteEmail = mh_setting('email');
$siteAddress = mh_setting('address');
$sitePhones = mh_phone_items(mh_setting('phone'));
$siteLogo = mh_settings_image('site_logo', 'assets/images/logos/logo-h.png');
$siteFavicon = mh_settings_image('favicon', 'assets/images/logos/fav.png');
$siteMetaTitle = mh_setting('meta_title', $siteName);
$siteMetaDescription = mh_setting('meta_description', $siteDescription);
$siteMetaKeywords = mh_setting('meta_keywords');
$siteSocialLinks = mh_social_links();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <base href="<?php echo htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8'); ?>">

    <!-- Primary SEO -->
   <title><?php echo mh_esc($siteMetaTitle); ?></title>

    <meta name="title" content="<?php echo mh_esc($siteMetaTitle); ?>">
   <meta name="description" content="<?php echo mh_esc($siteMetaDescription); ?>">
   <meta name="keywords" content="<?php echo mh_esc($siteMetaKeywords); ?>">
    <meta name="author" content="<?php echo mh_esc($siteName); ?>">
    <meta name="robots" content="index, follow">
    <meta name="language" content="English">
    <meta name="theme-color" content="#1E3A8A">

    <!-- Canonical -->
    <link rel="canonical" href="<?php echo htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8'); ?>">

    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo mh_esc($siteFavicon); ?>" />
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo mh_esc($siteFavicon); ?>" />
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo mh_esc($siteFavicon); ?>" />
    <link rel="manifest" href="assets/images/favicons/site.webmanifest" />

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?php echo mh_esc($siteName); ?>">
    <meta property="og:title" content="<?php echo mh_esc($siteMetaTitle); ?>">
    <meta property="og:description" content="<?php echo mh_esc($siteMetaDescription); ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:image" content="<?php echo mh_esc($siteUrl . '/' . ltrim($siteLogo, '/')); ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:locale" content="en_US">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo mh_esc($siteMetaTitle); ?>">
    <meta name="twitter:description" content="<?php echo mh_esc($siteMetaDescription); ?>">
    <meta name="twitter:image" content="<?php echo mh_esc($siteUrl . '/' . ltrim($siteLogo, '/')); ?>">
    <meta name="twitter:site" content="@MyHomeOrg">
    <meta name="twitter:creator" content="@MyHomeOrg">

    <!-- fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap"
        rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400..700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/animate.min.css" />
    <link rel="stylesheet" href="assets/css/custom-animate.css" />
    <link rel="stylesheet" href="assets/css/swiper.min.css" />
    <link rel="stylesheet" href="assets/css/font-awesome-all.css" />
    <link rel="stylesheet" href="assets/css/jarallax.css" />
    <link rel="stylesheet" href="assets/css/jquery.magnific-popup.css" />
    <link rel="stylesheet" href="assets/css/odometer.min.css" />
    <link rel="stylesheet" href="assets/css/flaticon.css">
    <link rel="stylesheet" href="assets/css/owl.carousel.min.css" />
    <link rel="stylesheet" href="assets/css/owl.theme.default.min.css" />
    <link rel="stylesheet" href="assets/css/nice-select.css" />
    <link rel="stylesheet" href="assets/css/jquery-ui.css" />
    <link rel="stylesheet" href="assets/css/aos.css" />
    <link rel="stylesheet" href="assets/css/vegas.min.css" />

    <link rel="stylesheet" href="assets/css/module-css/slider.css" />
    <link rel="stylesheet" href="assets/css/module-css/footer.css" />
    <link rel="stylesheet" href="assets/css/module-css/donate.css" />
    <link rel="stylesheet" href="assets/css/module-css/about.css" />
    <link rel="stylesheet" href="assets/css/module-css/services.css" />
    <link rel="stylesheet" href="assets/css/module-css/become-volenteer.css" />
    <link rel="stylesheet" href="assets/css/module-css/causes.css" />
    <link rel="stylesheet" href="assets/css/module-css/counter.css" />
    <link rel="stylesheet" href="assets/css/module-css/video.css" />
    <link rel="stylesheet" href="assets/css/module-css/team.css" />
    <link rel="stylesheet" href="assets/css/module-css/brand.css" />
    <link rel="stylesheet" href="assets/css/module-css/page-header.css" />
    <link rel="stylesheet" href="assets/css/module-css/testimonial.css" />
    <link rel="stylesheet" href="assets/css/module-css/donation.css" />
    <link rel="stylesheet" href="assets/css/module-css/faq.css" />
    <link rel="stylesheet" href="assets/css/module-css/blog.css" />
    <link rel="stylesheet" href="assets/css/module-css/gallery.css" />
    <link rel="stylesheet" href="assets/css/module-css/process.css" />
    <link rel="stylesheet" href="assets/css/module-css/sliding-text.css" />
    <link rel="stylesheet" href="assets/css/module-css/contact.css" />
    <link rel="stylesheet" href="assets/css/module-css/cta.css" />
    <link rel="stylesheet" href="assets/css/module-css/feature.css" />
    <link rel="stylesheet" href="assets/css/module-css/why-choose.css" />
    <link rel="stylesheet" href="assets/css/module-css/banner.css" />
    <link rel="stylesheet" href="assets/css/module-css/event.css" />
    <link rel="stylesheet" href="assets/css/contact-expert.css" />

    <!-- Template Styles -->
    <link rel="stylesheet" href="assets/css/style.css" />
    <link rel="stylesheet" href="assets/css/responsive.css" />
    <link rel="stylesheet" href="assets/css/site-responsive.css" />
<!-- Organization Schema -->
<script type="application/ld+json">
{
  "@context":"https://schema.org",
  "@type":"NGO",
  "name":"<?php echo mh_esc($siteName); ?>",
  "url":"<?php echo htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8'); ?>",
  "logo":"<?php echo mh_esc($siteUrl . '/' . ltrim($siteLogo, '/')); ?>",
  "image":"<?php echo mh_esc($siteUrl . '/' . ltrim($siteLogo, '/')); ?>",
  "description":"<?php echo mh_esc($siteDescription); ?>",
  "telephone":"<?php echo mh_esc($sitePhones[0]['label'] ?? ''); ?>",
  "address":{
    "@type":"PostalAddress",
    "streetAddress":"<?php echo mh_esc($siteAddress); ?>",
    "addressLocality":"",
    "addressRegion":"",
    "postalCode":"",
    "addressCountry":"IN"
  }
}
</script>
</head>

<body>




    <!-- Start sidebar widget content -->
    <div class="xs-sidebar-group info-group info-sidebar">
        <div class="xs-overlay xs-bg-black"></div>
        <div class="xs-sidebar-widget">
            <div class="sidebar-widget-container">
                <div class="widget-heading">
                    <a href="#" class="close-side-widget">X</a>
                </div>
                <div class="sidebar-textwidget">
                    <div class="sidebar-info-contents">
                        <div class="content-inner">
                            <div class="logo">
                                <a href="index.php"><img src="<?php echo mh_esc($siteLogo); ?>" alt="<?php echo mh_esc($siteName); ?>" /></a>
                            </div>
                            <div class="content-box">
                                <h4>About Us</h4>
                                <div class="inner-text">
                                    <p><?php echo mh_esc($siteDescription); ?></p>
                                </div>
                            </div>

                            <div class="form-inner">
                                <h4>Get a free quote</h4>
                                <form action="index.php" method="post">
                                    <div class="form-group">
                                        <input type="text" name="name" placeholder="Name" required="">
                                    </div>
                                    <div class="form-group">
                                        <input type="email" name="email" placeholder="Email" required="">
                                    </div>
                                    <div class="form-group">
                                        <textarea name="message" placeholder="Message..."></textarea>
                                    </div>
                                    <div class="form-group message-btn">
                                        <button class="thm-btn" type="submit" data-loading-text="Please wait...">
                                            <span class="thm-btn-text">Submit Now</span>
                                            <span class="thm-btn-icon-box"><i class="fas fa-arrow-right"></i></span>
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <div class="sidebar-contact-info">
                                <h4>Contact Info</h4>
                                <ul class="list-unstyled">
                                    <li>
                                        <span class="icon-pin"></span> <?php echo mh_esc($siteAddress); ?>
                                    </li>
                                    <li>
                                        <span class="icon-call"></span>
                                        <?php if (!empty($sitePhones)): ?>
                                            <a href="tel:<?php echo mh_esc($sitePhones[0]['href']); ?>"><?php echo mh_esc($sitePhones[0]['label']); ?></a>
                                        <?php endif; ?>
                                    </li>
                                    <li>
                                        <span class="icon-email"></span>
                                        <a href="mailto:<?php echo mh_esc($siteEmail); ?>"><?php echo mh_esc($siteEmail); ?></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="thm-social-link1">
                                <ul class="social-box list-unstyled">
                                    <?php foreach ($siteSocialLinks as $social): ?>
                                    <li>
                                        <a href="<?php echo mh_esc($social['url']); ?>" target="_blank" rel="noopener" aria-label="<?php echo mh_esc($social['label']); ?>"><i class="<?php echo mh_esc($social['icon']); ?>" aria-hidden="true"></i></a>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End sidebar widget content -->


    <div class="page-wrapper">
        <header class="main-header-three">
            <div class="main-menu-three__top">
                <div class="main-menu-three__top-inner">
                    <ul class="list-unstyled main-menu-three__contact-list">
                        <li>
                            <div class="icon">
                                <i class="icon-email"></i>
                            </div>
                            <div class="text">
                                <p><a href="mailto:<?php echo mh_esc($siteEmail); ?>"><?php echo mh_esc($siteEmail); ?></a>
                                </p>
                            </div>
                        </li>
                        <li>
                            <div class="icon">
                                <i class="icon-call"></i>
                            </div>
                            <div class="text">
                                <p>
                                    <?php foreach ($sitePhones as $index => $phone): ?>
                                        <?php echo $index > 0 ? ', ' : ''; ?><a href="tel:<?php echo mh_esc($phone['href']); ?>"><?php echo mh_esc($phone['label']); ?></a>
                                    <?php endforeach; ?>
                                </p>
                            </div>
                        </li>
                    </ul>
                    <div class="main-menu-three__top-right">
                        <ul class="list-unstyled main-menu-three__top-menu">

                            <li><a href="donate.php">Donate Now</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <nav class="main-menu main-menu-three">
                <div class="main-menu-three__wrapper">
                    <div class="main-menu-three__wrapper-inner">
                        <div class="main-menu-three__left">
                            <div class="main-menu-three__logo">
                                <a href="index.php"><img src="<?php echo mh_esc($siteLogo); ?>" alt="<?php echo mh_esc($siteName); ?>" class="site-logo-img"></a>
                            </div>
                        </div>
                        <div class="main-menu-three__main-menu-box">
                            <a href="#" class="mobile-nav__toggler"><i class="fa fa-bars"></i></a>
                            <ul class="main-menu__list">
                                <li class=" current">
                                    <a href="index.php">Home </a>

                                </li>
                                <li>
                                    <a href="about.php">About</a>
                                </li>
                                <li>
                                    <a href="events.php">Events</a>
                                </li>
                                <li>
                                    <a href="activities.php">Activities</a>
                                </li>
                                <li>
                                    <a href="gallery.php">Gallery</a>
                                </li>
                                <!-- <li class="dropdown">
                                    <a href="#">Pages</a>
                                    <ul class="shadow-box">
                                        <li class="dropdown"><a href="#">Events</a>
                                            <ul>
                                                <li><a href="events.php">Events</a></li>
                                                <li><a href="events-list.php">Events List</a></li>
                                                <li><a href="event-details.php">Event Details</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="volunteer.php">Volunteer</a></li>
                                        <li><a href="volunteer-carousel.php">Volunteer Carousel</a></li>
                                        <li><a href="become-volunteer.php">Become A Volunteer</a></li>
                                        <li><a href="volunteer-details.php">Volunteer Details</a></li>
                                        <li><a href="projects.php">Projects</a></li>
                                        <li><a href="project-details.php">Project Details</a></li>
                                        <li><a href="testimonials.php">Testimonials</a></li>
                                        <li><a href="testimonial-carousel.php">Testimonials Carousel</a></li>
                                        <li><a href="faq.php">FAQs</a></li>
                                        <li><a href="404.php">404 Error</a></li>
                                        <li><a href="coming-soon.php">Coming Soon</a></li>
                                    </ul>
                                </li>
                                <li class="dropdown">
                                    <a href="#">Donations</a>
                                    <ul class="shadow-box">
                                        <li><a href="donations.php">Donations</a></li>
                                        <li><a href="donations-carousel.php">Donations Carousel</a></li>
                                        <li><a href="donation-details.php">Donation Details</a></li>
                                        <li><a href="donate-now.php">Donate Now</a></li>
                                    </ul>
                                </li>
                                <li class="dropdown">
                                    <a href="#">Shop</a>
                                    <ul class="shadow-box">
                                        <li><a href="products.php">Products</a></li>
                                        <li><a href="product-details.php">Product Details</a></li>
                                        <li><a href="cart.php">Cart</a></li>
                                        <li><a href="checkout.php">Checkout</a></li>
                                        <li><a href="wishlist.php">Wishlist</a></li>
                                        <li><a href="sign-up.php">Sign Up</a></li>
                                        <li><a href="login.php">Login</a></li>
                                    </ul>
                                </li>
                                <li class="dropdown">
                                    <a href="#">Blog</a>
                                    <ul class="shadow-box">
                                        <li><a href="blog.php">Blog</a></li>
                                        <li><a href="blog-carousel.php">Blog Carousel</a></li>
                                        <li><a href="blog-standard.php">Blog Standard</a></li>
                                        <li><a href="blog-left-sidebar.php">Blog Left Sidebar</a></li>
                                        <li><a href="blog-right-sidebar.php">Blog Right Sidebar</a></li>
                                        <li><a href="blog-details.php">Blog Details</a></li>
                                    </ul>
                                </li> -->
                                <li>
                                    <a href="contact.php">Contact</a>
                                </li>
                            </ul>
                        </div>
                        <!-- <div class="main-menu-three__right">
                            <div class="main-menu-three__btn-box">
                                <a href="donate-now.php" class="thm-btn">
                                    <span class="thm-btn-text">Donate Now</span>
                                    <span class="thm-btn-icon-box"><i class="fas fa-arrow-right"></i></span>
                                </a>
                            </div>
                            <div class="main-menu-three__search-box">
                                <span class="main-menu-three__search searcher-toggler-box icon-search"></span>
                            </div>
                            <div class="main-menu-three__cart">
                                <a href="cart.php">
                                    <span class="icon-shopping-cart"></span>
                                    <span class="main-menu-three__cart-count">02</span>
                                </a>
                            </div>
                            <div class="main-menu-three__nav-sidebar-icon">
                                <a class="navSidebar-button" href="#">
                                    <span class="icon-dots-menu-three-one"></span>
                                    <span class="icon-dots-menu-three-two"></span>
                                    <span class="icon-dots-menu-three-three"></span>
                                </a>
                            </div>
                        </div> -->
                    </div>
                </div>
            </nav>
        </header>

        <div class="stricky-header stricked-menu main-menu main-menu-three">
            <div class="sticky-header__content"></div><!-- /.sticky-header__content -->
        </div><!-- /.stricky-header -->
