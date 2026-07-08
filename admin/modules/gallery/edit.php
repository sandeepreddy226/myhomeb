<?php
define('ROOT_PATH', true);
$page_title = 'Edit Gallery Image';
$page_css = ['modules.css'];
$page_js = ['admin-modules.js'];

require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

$error = '';
$flash = bhcr_get_flash('admin_gallery_form');
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

try {
    $stmt = $pdo->prepare("SELECT * FROM gallery_images WHERE id = ?");
    $stmt->execute([$id]);
    $image = $stmt->fetch();
    if (!$image) {
        header("Location: list.php");
        exit();
    }
} catch (Exception $e) {
    $error = "Failed to load image.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $show_on_home = isset($_POST['show_on_home']) ? 1 : 0;
        $remove_image = isset($_POST['remove_image']);
        $image_path = $image['image_path'];
        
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
                // Delete old image
                if ($image_path && file_exists($upload_dir . $image_path)) {
                    unlink($upload_dir . $image_path);
                }
                
                $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = 'gallery_' . time() . '_' . uniqid() . '.' . $extension;
                $upload_path = $upload_dir . $filename;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    $image_path = $filename;
                } else {
                    $error = "Failed to upload image!";
                }
            }
        } elseif ($remove_image && $image_path) {
            $upload_dir = ROOT_DIR . 'uploads/gallery/';
            if (file_exists($upload_dir . $image_path)) {
                unlink($upload_dir . $image_path);
            }
            $image_path = '';
        }
        
        if (empty($error)) {
            $stmt = $pdo->prepare("
                UPDATE gallery_images 
                SET image_path = ?, show_on_home = ?
                WHERE id = ?
            ");
            $stmt->execute([$image_path, $show_on_home, $id]);

            bhcr_set_flash('admin_gallery_form', 'success', 'Image updated successfully!');
            header('Location: list.php');
            exit();
        }
    } catch (Exception $e) {
        $error = "Failed to update image: " . $e->getMessage();
    }
}

include_once '../../includes/header.php';
?>

<div class="admin-module-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1><i class="fas fa-edit me-2"></i>Edit Gallery Image</h1>
            <p>Update image</p>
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
                    <label class="form-label" for="image">Image</label>
                    <input type="file" class="form-control-file" id="image" name="image" accept="image/*">
                    <small class="form-text">Leave empty to keep current image</small>
                    
                    <?php if ($image['image_path']): ?>
                    <div class="form-check mt-2">
                        <input type="checkbox" class="form-check-input" id="remove_image" name="remove_image">
                        <label class="form-check-label" for="remove_image">Remove current image</label>
                    </div>
                    <div class="mt-2">
                        <?php 
                        $img_path = $image['image_path'];
                        if (strpos($img_path, 'assets/') === 0 || strpos($img_path, 'http') === 0) {
                            $display_path = $img_path;
                        } else {
                            $display_path = BASE_URL . 'uploads/gallery/' . basename($img_path);
                        }
                        ?>
                        <img src="<?php echo $display_path; ?>" 
                             alt="Current image" style="max-width: 100%; max-height: 150px;">
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label">Show on Homepage</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="show_on_home" name="show_on_home" <?php echo $image['show_on_home'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="show_on_home">Display on homepage gallery</label>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-submit">
                <i class="fas fa-save me-2"></i> Update Image
            </button>
            <a href="list.php" class="btn-cancel">
                <i class="fas fa-times me-2"></i> Cancel
            </a>
        </div>
    </form>
</div>

<?php include_once '../../includes/footer.php'; ?>