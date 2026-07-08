<?php
include 'includes/header.php';
require_once 'includes/frontend-data.php';

$id = max(0, (int) ($_GET['id'] ?? 0));
$activity = mh_fetch_one("SELECT * FROM activities WHERE id = ? AND status = 1", [$id]);
$recentActivities = mh_fetch_all("SELECT id, activity_title FROM activities WHERE status = 1 ORDER BY sort_order ASC, created_at DESC LIMIT 8");

if (!$activity) {
    $activity = [
        'activity_title' => 'Activity Not Found',
        'activity_category' => '',
        'short_description' => '',
        'description' => 'The requested activity is not available.',
        'image' => '',
        'start_date' => '',
        'end_date' => '',
        'location' => '',
        'impact_number' => '',
        'impact_label' => '',
    ];
}

$imageUrl = mh_asset_url($activity['image'] ?? '', 'uploads/activities');
?>
<!--Page Header Start-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/fbg.png);"></div>

    <div class="container">
        <div class="page-header__inner">
            <h2><?php echo mh_esc($activity['activity_title']); ?></h2>
            <div class="thm-breadcrumb__box">
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="index.php">Home</a></li>
                    <li><span class="fas fa-angle-right"></span></li>
                    <li><a href="activities.php">Activities</a></li>
                    <li><span class="fas fa-angle-right"></span></li>
                    <li><?php echo mh_esc($activity['activity_title']); ?></li>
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
                        <img src="<?php echo mh_esc($imageUrl); ?>" alt="<?php echo mh_esc($activity['activity_title']); ?>">
                    </div>

                    <div class="blog-details__content">
                        <h3 class="blog-details__title"><?php echo mh_esc($activity['activity_title']); ?></h3>

                        <?php if (!empty($activity['short_description'])): ?>
                            <p class="blog-details__text-1"><?php echo nl2br(mh_esc($activity['short_description'])); ?></p>
                        <?php endif; ?>

                        <p class="blog-details__text-2"><?php echo nl2br(mh_esc($activity['description'])); ?></p>

                        <?php if (!empty($activity['impact_number']) || !empty($activity['location']) || !empty($activity['start_date'])): ?>
                            <div class="blog-details__quote-box">
                                <p class="blog-details__quote-text">
                                    <?php if (!empty($activity['impact_number'])): ?>
                                        Impact: <?php echo mh_esc($activity['impact_number'] . ' ' . $activity['impact_label']); ?><br>
                                    <?php endif; ?>
                                    <?php if (!empty($activity['location'])): ?>
                                        Location: <?php echo mh_esc($activity['location']); ?><br>
                                    <?php endif; ?>
                                    <?php if (!empty($activity['start_date'])): ?>
                                        Start Date: <?php echo mh_esc(date('M d, Y', strtotime($activity['start_date']))); ?><br>
                                    <?php endif; ?>
                                    <?php if (!empty($activity['end_date'])): ?>
                                        End Date: <?php echo mh_esc(date('M d, Y', strtotime($activity['end_date']))); ?>
                                    <?php endif; ?>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-5">
                <div class="sidebar">
                    <div class="sidebar__single sidebar__category">
                        <div class="sidebar__title-box">
                            <h3 class="sidebar__title">Activities</h3>
                        </div>

                        <ul class="sidebar__category-list list-unstyled">
                            <?php foreach ($recentActivities as $sidebarActivity): ?>
                                <li>
                                    <a href="activities-details.php?id=<?php echo (int) $sidebarActivity['id']; ?>">
                                        <?php echo mh_esc($sidebarActivity['activity_title']); ?>
                                        <span class="sidebar__category-icon">
                                            <i class="fas fa-angle-double-right"></i>
                                        </span>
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
