<?php
include 'includes/header.php';
require_once 'includes/frontend-data.php';

$id = max(0, (int) ($_GET['id'] ?? 0));
$event = mh_fetch_one("SELECT * FROM events WHERE id = ? AND status = 1", [$id]);
$recentEvents = mh_fetch_all("SELECT id, event_title FROM events WHERE status = 1 ORDER BY sort_order ASC, event_date DESC LIMIT 8");

if (!$event) {
    $event = [
        'event_title' => 'Event Not Found',
        'event_category' => '',
        'short_description' => '',
        'description' => 'The requested event is not available.',
        'image' => '',
        'event_date' => '',
        'event_time' => '',
        'location' => '',
        'venue' => '',
        'organizer' => '',
        'contact_email' => '',
        'contact_phone' => '',
        'registration_link' => '',
    ];
}

$imageUrl = mh_asset_url($event['image'] ?? '', 'uploads/events');
?>
<!--Page Header Start-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/fbg.png);"></div>

    <div class="page-header__shape-2 float-bob-y">
        <img src="assets/images/shapes/page-header-shape-2.png" alt="">
    </div>
    <div class="container">
        <div class="page-header__inner">
            <h2><?php echo mh_esc($event['event_title']); ?></h2>
            <div class="thm-breadcrumb__box">
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="index.php">Home</a></li>
                    <li><span class="fas fa-angle-right"></span></li>
                    <li><a href="events.php">Events</a></li>
                    <li><span class="fas fa-angle-right"></span></li>
                    <li><?php echo mh_esc($event['event_title']); ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>
<!--Page Header End-->

<!--Blog Details Start-->
<section class="blog-details">
    <div class="container">
        <div class="row">
            <div class="col-xl-8 col-lg-7">
                <div class="blog-details__left">
                    <div class="blog-details__img">
                        <img src="<?php echo mh_esc($imageUrl); ?>" alt="<?php echo mh_esc($event['event_title']); ?>">
                    </div>
                    <div class="blog-details__content">
                        <h3 class="blog-details__title"><?php echo mh_esc($event['event_title']); ?></h3>

                        <?php if (!empty($event['short_description'])): ?>
                            <p class="blog-details__text-1"><?php echo nl2br(mh_esc($event['short_description'])); ?></p>
                        <?php endif; ?>

                        <p class="blog-details__text-2"><?php echo nl2br(mh_esc($event['description'])); ?></p>

                        <?php if (!empty($event['event_date']) || !empty($event['location']) || !empty($event['venue'])): ?>
                            <div class="blog-details__quote-box">
                                <p class="blog-details__quote-text">
                                    <?php if (!empty($event['event_date'])): ?>
                                        Date: <?php echo mh_esc(date('M d, Y', strtotime($event['event_date']))); ?><br>
                                    <?php endif; ?>
                                    <?php if (!empty($event['event_time'])): ?>
                                        Time: <?php echo mh_esc($event['event_time']); ?><br>
                                    <?php endif; ?>
                                    <?php if (!empty($event['location'])): ?>
                                        Location: <?php echo mh_esc($event['location']); ?><br>
                                    <?php endif; ?>
                                    <?php if (!empty($event['venue'])): ?>
                                        Venue: <?php echo mh_esc($event['venue']); ?>
                                    <?php endif; ?>
                                </p>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($event['organizer']) || !empty($event['contact_email']) || !empty($event['contact_phone']) || !empty($event['registration_link'])): ?>
                            <p class="blog-details__text-3">
                                <?php if (!empty($event['organizer'])): ?>
                                    Organizer: <?php echo mh_esc($event['organizer']); ?><br>
                                <?php endif; ?>
                                <?php if (!empty($event['contact_email'])): ?>
                                    Email: <a href="mailto:<?php echo mh_esc($event['contact_email']); ?>"><?php echo mh_esc($event['contact_email']); ?></a><br>
                                <?php endif; ?>
                                <?php if (!empty($event['contact_phone'])): ?>
                                    Phone: <a href="tel:<?php echo mh_esc($event['contact_phone']); ?>"><?php echo mh_esc($event['contact_phone']); ?></a><br>
                                <?php endif; ?>
                                <?php if (!empty($event['registration_link'])): ?>
                                    <a href="<?php echo mh_esc($event['registration_link']); ?>" target="_blank" rel="noopener">Register Now</a>
                                <?php endif; ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-5">
                <div class="sidebar">
                    <div class="sidebar__single sidebar__category">
                        <div class="sidebar__title-box">
                            <h3 class="sidebar__title">Events</h3>
                        </div>
                        <ul class="sidebar__category-list list-unstyled">
                            <?php foreach ($recentEvents as $sidebarEvent): ?>
                                <li>
                                    <a href="event-details.php?id=<?php echo (int) $sidebarEvent['id']; ?>">
                                        <?php echo mh_esc($sidebarEvent['event_title']); ?>
                                        <span class="sidebar__category-icon"><i class="fas fa-angle-double-right"></i></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--Blog Details End-->
<?php include 'includes/footer.php'; ?>
