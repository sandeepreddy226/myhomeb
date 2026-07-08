<?php
include 'includes/header.php';
require_once 'includes/frontend-data.php';

$perPage = 8;
$page = mh_page();
$totalImages = mh_count_rows('gallery_images');
$totalPages = max(1, (int) ceil($totalImages / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;
$images = mh_fetch_all(
    "SELECT * FROM gallery_images ORDER BY sort_order ASC, created_at DESC LIMIT {$perPage} OFFSET {$offset}"
);
?>
<!--Page Header Start-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url(assets/images/backgrounds/gbg.png);"></div>

    <div class="container">
        <div class="page-header__inner">
            <h2>Gallery</h2>
            <div class="thm-breadcrumb__box">
                <ul class="thm-breadcrumb list-unstyled">
                    <li><a href="index.php">Home</a></li>
                    <li><span class="fas fa-angle-right"></span></li>
                    <li>Gallery</li>
                </ul>
            </div>
        </div>
    </div>
</section>
<!--Page Header End-->

<!--Gallery Page Start-->
<section class="gallery-page">
    <div class="container">
        <div class="row">
            <?php if (empty($images)): ?>
                <div class="col-12 text-center">
                    <p>No gallery images are available right now.</p>
                </div>
            <?php endif; ?>

            <?php foreach ($images as $image): ?>
                <?php $imageUrl = mh_asset_url($image['image_path'] ?? '', 'uploads/gallery'); ?>
                <div class="col-xl-3 col-lg-3 col-md-6">
                    <div class="gallery-one__single">
                        <div class="gallery-one__img">
                            <img src="<?php echo mh_esc($imageUrl); ?>" alt="Gallery image">
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php mh_render_pagination($page, $totalPages, 'gallery.php'); ?>
    </div>
</section>
<!--Gallery Page End-->

<?php include 'includes/footer.php'; ?>

<style>
    .gallery-page .gallery-one__single {
        margin-bottom: 30px;
    }
</style>
