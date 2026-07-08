<!--==============================
    Site Footer Two Start
================================-->
<style>
    /* Center only Quick Links column on Desktop */
    @media (min-width:992px) {
        .footer-widget-two__links {
            width: fit-content;
            margin: 0 auto;
            text-align: left;
        }
    }

    .footer-widget-two__services-list li a i {
        margin-right: 8px;
    }
</style>

<footer class="site-footer-two">

    <div class="site-footer-two__top">

        <div class="site-footer-two__bg" style="background-image: url(assets/images/backgrounds/site-footer-bg.jpg);">
        </div>

        <div class="site-footer-two__shape-1 float-bob-y">
            <img src="assets/images/shapes/site-footer-two-shape-1.png" alt="">
        </div>

        <div class="container">

            <div class="site-footer-two__top-inner">

                <div class="row">

                    <!-- About -->
                    <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="100ms">

                        <div class="footer-widget-two__about">

                            <div class="footer-widget-two__about-logo">
                                <a href="index.php">
                                    <img src="<?php echo mh_esc(mh_settings_image('footer_logo', mh_settings_image('site_logo', 'assets/images/logos/logo-h.png'))); ?>" alt="<?php echo mh_esc(mh_setting('site_name')); ?>"
                                        style="height: 60px;">
                                </a>
                            </div>

                            <p class="footer-widget-two__about-text">
                                <?php echo mh_esc(mh_setting('site_description')); ?>
                            </p>

                            <div class="site-footer-two__social">

                                <?php foreach (mh_social_links() as $social): ?>
                                <a href="<?php echo mh_esc($social['url']); ?>" target="_blank" rel="noopener" aria-label="<?php echo mh_esc($social['label']); ?>">
                                    <i class="<?php echo mh_esc($social['icon']); ?>"></i>
                                </a>
                                <?php endforeach; ?>

                            </div>

                        </div>

                    </div>

                    <!-- Quick Links -->
                    <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="300ms">

                        <div class="footer-widget-two__links">

                            <h4 class="footer-widget-two__title">
                                Quick Links
                            </h4>

                            <ul class="footer-widget-two__services-list list-unstyled">

                                <li>
                                    <a href="index.php">
                                        <i class="fa fa-angle-double-right"></i>
                                        Home
                                    </a>
                                </li>

                                <li>
                                    <a href="about.php">
                                        <i class="fa fa-angle-double-right"></i>
                                        About Us
                                    </a>
                                </li>

                                <li>
                                    <a href="activities.php">
                                        <i class="fa fa-angle-double-right"></i>
                                        Activities
                                    </a>
                                </li>

                                <li>
                                    <a href="events.php">
                                        <i class="fa fa-angle-double-right"></i>
                                        Events
                                    </a>
                                </li>

                                <li>
                                    <a href="gallery.php">
                                        <i class="fa fa-angle-double-right"></i>
                                        Gallery
                                    </a>
                                </li>

                                <li>
                                    <a href="contact.php">
                                        <i class="fa fa-angle-double-right"></i>
                                        Contact Us
                                    </a>
                                </li>

                            </ul>

                        </div>

                    </div>

                    <!-- Contact -->
                    <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="400ms">

                        <div class="footer-widget-two__contact">

                            <h3 class="footer-widget-two__title">
                                Contact Info
                            </h3>

                            <ul class="footer-widget-two__contact-list list-unstyled">

                                <li>

                                    <div class="icon">
                                        <span class="icon-call"></span>
                                    </div>

                                    <p>
                                        <?php foreach (mh_phone_items(mh_setting('phone')) as $index => $phone): ?>
                                            <?php echo $index > 0 ? ', ' : ''; ?><a href="tel:<?php echo mh_esc($phone['href']); ?>"><?php echo mh_esc($phone['label']); ?></a><?php echo $index === 1 ? '<br>' : ''; ?>
                                        <?php endforeach; ?>
                                    </p>
                                </li>

                                <li>

                                    <div class="icon">
                                        <span class="icon-email"></span>
                                    </div>

                                    <p>
                                        <a href="mailto:<?php echo mh_esc(mh_setting('email')); ?>">
                                            <?php echo mh_esc(mh_setting('email')); ?>
                                        </a>
                                    </p>

                                </li>

                                <li>

                                    <div class="icon">
                                        <span class="icon-pin"></span>
                                    </div>

                                    <p>
                                        <?php echo nl2br(mh_esc(mh_setting('address'))); ?>
                                    </p>

                                </li>

                            </ul>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- Footer Bottom -->
        <div class="site-footer-two__bottom">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="site-footer-two__bottom-inner">

                            <!-- Left -->
                            <div class="site-footer-two__copyright">
                                <p class="site-footer-two__copyright-text">
                                    &copy; 2026 <strong><?php echo mh_esc(mh_setting('site_name')); ?></strong>. All Rights Reserved.
                                </p>
                            </div>

                            <!-- Right -->
                            <div class="site-footer-two__bottom-menu-box">
                                <p class="site-footer-two__copyright-text mb-0">
                                    Design &amp; Developed by
                                    <a href="https://dizisolutions.com" target="_blank">
                                        <strong>DiziSolutions</strong>
                                    </a>
                                </p>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</footer>
<!--==============================
    Site Footer Two End
================================-->

</div><!-- /.page-wrapper -->


<div class="mobile-nav__wrapper">
    <div class="mobile-nav__overlay mobile-nav__toggler"></div>
    <!-- /.mobile-nav__overlay -->
    <div class="mobile-nav__content">
        <span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>

        <div class="logo-box">
            <a href="index.php" aria-label="logo image"><img src="<?php echo mh_esc(mh_settings_image('site_logo', 'assets/images/logos/logo-h.png')); ?>" width="140"
                    alt="<?php echo mh_esc(mh_setting('site_name')); ?>" /></a>
        </div>
        <!-- /.logo-box -->
        <div class="mobile-nav__container"></div>
        <!-- /.mobile-nav__container -->

        
       


    </div>
    <!-- /.mobile-nav__content -->
</div>
<!-- /.mobile-nav__wrapper -->

<!-- Search Popup -->
<div class="search-popup">
    <div class="color-layer"></div>
    <button class="close-search"><span class="far fa-times fa-fw"></span></button>
    <form method="post" action="blog.php">
        <div class="form-group">
            <input type="search" name="search-field" value="" placeholder="Search Here" required="">
            <button type="submit"><i class="fas fa-search"></i></button>
        </div>
    </form>
</div>
<!-- End Search Popup -->

<a href="#" data-target="html" class="scroll-to-target scroll-to-top">
    <span class="scroll-to-top__wrapper"><span class="scroll-to-top__inner"></span></span>
    <span class="scroll-to-top__text"> Go Back Top</span>
</a>


<script src="assets/js/jquery-3.6.0.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/jarallax.min.js"></script>
<script src="assets/js/jquery.ajaxchimp.min.js"></script>
<script src="assets/js/jquery.appear.min.js"></script>
<script src="assets/js/swiper.min.js"></script>
<script src="assets/js/jquery.magnific-popup.min.js"></script>
<script src="assets/js/jquery.validate.min.js"></script>
<script src="assets/js/odometer.min.js"></script>
<script src="assets/js/wNumb.min.js"></script>
<script src="assets/js/wow.js"></script>
<script src="assets/js/isotope.js"></script>
<script src="assets/js/owl.carousel.min.js"></script>
<script src="assets/js/jquery-ui.js"></script>
<script src="assets/js/jquery.nice-select.min.js"></script>
<script src="assets/js/marquee.min.js"></script>
<script src="assets/js/countdown.min.js"></script>
<script src="assets/js/jquery-sidebar-content.js"></script>
<script src="assets/js/aos.js"></script>
<script src="assets/js/vegas.min.js"></script>
<script src="assets/js/gsap/gsap.js"></script>
<script src="assets/js/gsap/ScrollTrigger.js"></script>
<script src="assets/js/gsap/SplitText.js"></script>




<!-- template js -->
<script src="assets/js/script.js"></script>
</body>

</html>
