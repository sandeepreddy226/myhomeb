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
    ];
}

$imageUrl = mh_asset_url($activity['image'] ?? '', 'uploads/activities');
?>
<!--Page Header Start-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/acbg.png);"></div>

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

                        <?php if (!empty($activity['description'])): ?>
                            <p class="blog-details__text-2"><?php echo nl2br(mh_esc($activity['description'])); ?></p>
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
