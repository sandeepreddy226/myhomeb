<?php
include 'includes/header.php';
require_once 'includes/frontend-data.php';

$perPage = 6;
$page = mh_page();
$totalEvents = mh_count_rows('events', 'status = 1');
$totalPages = max(1, (int) ceil($totalEvents / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;
$events = mh_fetch_all(
    "SELECT * FROM events WHERE status = 1 ORDER BY sort_order ASC, event_date DESC LIMIT {$perPage} OFFSET {$offset}"
);
?>
<!--Page Header Start-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/ebg.png);"></div>

    <div class="container">
        <div class="page-header__inner">
            <h2>Events</h2>
            <div class="thm-breadcrumb__box">
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="index.php">Home</a></li>
                    <li><span class="fas fa-angle-right"></span></li>
                    <li>Events</li>
                </ul>
            </div>
        </div>
    </div>
</section>
<!--Page Header End-->

<!--Events Page Start-->
<section class="causes-one causes-page">
    <div class="container">
        <div class="row">
            <?php if (empty($events)): ?>
                <div class="col-12 text-center">
                    <p>No events are available right now.</p>
                </div>
            <?php endif; ?>

            <?php foreach ($events as $index => $event): ?>
                <?php
                $detailUrl = 'event-details.php?id=' . (int) $event['id'];
                $imageUrl = mh_asset_url($event['image'] ?? '', 'uploads/events');
                $delay = (($index % 3) + 1) * 100;
                ?>
                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="<?php echo $delay; ?>ms">
                    <div class="causes-one__single">
                        <div class="causes-one__arrow">
                            <a href="<?php echo mh_esc($detailUrl); ?>"><span class="icon-right-arrow"></span></a>
                        </div>
                        <div class="causes-one__img-box">
                            <div class="causes-one__img">
                                <img src="<?php echo mh_esc($imageUrl); ?>" alt="<?php echo mh_esc($event['event_title']); ?>">
                            </div>
                            <div class="causes-one__tag">
                                <span><?php echo mh_esc($event['event_category']); ?></span>
                            </div>
                        </div>
                        <div class="causes-one__content">
                            <h3 class="causes-one__title">
                                <a href="<?php echo mh_esc($detailUrl); ?>"><?php echo mh_esc($event['event_title']); ?></a>
                            </h3>
                            <p class="causes-one__text">
                                <?php echo mh_esc(mh_excerpt($event['short_description'] ?: $event['description'])); ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php mh_render_pagination($page, $totalPages, 'events.php'); ?>
    </div>
</section>
<!--Events Page End-->

<?php include 'includes/footer.php'; ?>
