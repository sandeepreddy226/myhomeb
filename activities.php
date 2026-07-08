<?php
include 'includes/header.php';
require_once 'includes/frontend-data.php';

$perPage = 6;
$page = mh_page();
$totalActivities = mh_count_rows('activities', 'status = 1');
$totalPages = max(1, (int) ceil($totalActivities / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;
$activities = mh_fetch_all(
    "SELECT * FROM activities WHERE status = 1 ORDER BY sort_order ASC, created_at DESC LIMIT {$perPage} OFFSET {$offset}"
);
?>
<!--Page Header Start-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/acbg.png);"></div>

    <div class="container">
        <div class="page-header__inner">
            <h2>Activities</h2>
            <div class="thm-breadcrumb__box">
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="index.php">Home</a></li>
                    <li><span class="fas fa-angle-right"></span></li>
                    <li>Activities</li>
                </ul>
            </div>
        </div>
    </div>
</section>
<!--Page Header End-->

<!--Activities Page Start-->
<section class="causes-one causes-page" style="padding-bottom: 90px;">
    <div class="container">
        <div class="row">
            <?php if (empty($activities)): ?>
                <div class="col-12 text-center">
                    <p>No activities are available right now.</p>
                </div>
            <?php endif; ?>

            <?php foreach ($activities as $index => $activity): ?>
                <?php
                $detailUrl = 'activities-details.php?id=' . (int) $activity['id'];
                $imageUrl = mh_asset_url($activity['image'] ?? '', 'uploads/activities');
                $delay = (($index % 3) + 1) * 100;
                ?>
                <div class="col-xl-4 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="<?php echo $delay; ?>ms">
                    <div class="causes-one__single">
                        <div class="causes-one__arrow">
                            <a href="<?php echo mh_esc($detailUrl); ?>"><span class="icon-right-arrow"></span></a>
                        </div>
                        <div class="causes-one__img-box">
                            <div class="causes-one__img">
                                <img src="<?php echo mh_esc($imageUrl); ?>" alt="<?php echo mh_esc($activity['activity_title']); ?>">
                            </div>
                            <div class="causes-one__tag">
                                <span><?php echo mh_esc($activity['activity_category']); ?></span>
                            </div>
                        </div>
                        <div class="causes-one__content">
                            <h3 class="causes-one__title">
                                <a href="<?php echo mh_esc($detailUrl); ?>"><?php echo mh_esc($activity['activity_title']); ?></a>
                            </h3>
                            <p class="causes-one__text">
                                <?php echo mh_esc(mh_excerpt($activity['short_description'] ?: $activity['description'])); ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php mh_render_pagination($page, $totalPages, 'activities.php'); ?>
    </div>
</section>
<!--Activities Page End-->

<style>
    .causes-page .causes-one__single {
        margin-bottom: 30px;
    }

    .causes-page .causes-one__img::before {
        background-color: rgba(var(--helpest-base-rgb), .30);
    }

    .causes-page .causes-one__tag,
    .causes-page .causes-one__arrow a,
    .causes-page .causes-one__arrow a:hover,
    .causes-page .causes-one__single:hover .causes-one__arrow a {
        background-color: var(--helpest-base);
    }

    .causes-page .causes-one__title a:hover {
        color: var(--helpest-base);
    }
</style>

<?php include 'includes/footer.php'; ?>
