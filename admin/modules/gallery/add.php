<?php
define('ROOT_PATH', true);
$page_title = 'Add New Gallery Image';
$page_css = ['modules.css'];
$page_js = ['admin-modules.js'];

require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

$error = '';
$flash = bhcr_get_flash('admin_gallery_form');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $show_on_home = isset($_POST['show_on_home']) ? 1 : 0;
        
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = ROOT_DIR . 'uploads/gallery/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $max_size = 5 * 1024 * 1024;
            
            if (!in_array($_FILES['image']['type'], $allowed_types)) {
                $error = "Only JPG, PNG, GIF, and WebP images are allowed!";
            } elseif ($_FILES['image']['size'] > $max_size) {
                $error = "Image size must be less than 5MB!";
            } else {
                $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = 'gallery_' . time() . '_' . uniqid() . '.' . $extension;
                $upload_path = $upload_dir . $filename;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    // Insert into database
                    $stmt = $pdo->prepare("
                        INSERT INTO gallery_images (image_path, show_on_home, created_at)
                        VALUES (?, ?, NOW())
                    ");
                    $stmt->execute([$filename, $show_on_home]);

                    bhcr_set_flash('admin_gallery_form', 'success', 'Image added successfully!');
                    header('Location: list.php');
                    exit();
                } else {
                    $error = "Failed to upload image!";
                }
            }
        } else {
            $error = "Image is required!";
        }
    } catch (Exception $e) {
        $error = "Failed to add image: " . $e->getMessage();
    }
}

include_once '../../includes/header.php';
?>

<div class="admin-module-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1><i class="fas fa-plus-circle me-2"></i>Add New Gallery Image</h1>
            <p>Add a new image to your website gallery</p>
        </div>
        <a href="list.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>
</div>

<?php if ($flash && ($flash['type'] ?? '') === 'success'): ?>
<div class="module-alert module-alert-success">
    <i class="fas fa-check-circle me-2"></i> <?php echo htmlspecialchars($flash['message'] ?? ''); ?>
</div>
<?php endif; ?>

<?php if ($error): ?>
<div class="module-alert module-alert-error">
    <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
</div>
<?php endif; ?>

<div class="admin-module-form">
    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-8">
                <div class="form-group">
                    <label class="form-label" for="image">Image *</label>
                    <input type="file" class="form-control-file" id="image" name="image" 
                           accept="image/*" required>
                    <small class="form-text">Recommended size: 800x600px, Max: 5MB</small>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label">Show on Homepage</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="show_on_home" name="show_on_home" checked>
                        <label class="form-check-label" for="show_on_home">Display on homepage gallery</label>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-submit">
                <i class="fas fa-save me-2"></i> Add Image
            </button>
            <a href="list.php" class="btn-cancel">
                <i class="fas fa-times me-2"></i> Cancel
            </a>
        </div>
    </form>
</div>

<?php include_once '../../includes/footer.php'; ?>