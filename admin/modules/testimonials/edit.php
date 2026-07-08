<?php
define('ROOT_PATH', true);
$page_title = 'Edit Testimonial';
$page_css = ['modules.css'];
$page_js = ['admin-modules.js'];

require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

$error = '';
$flash = bhcr_get_flash('admin_testimonials_form');
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

try {
    $stmt = $pdo->prepare("SELECT * FROM testimonials WHERE id = ?");
    $stmt->execute([$id]);
    $testimonial = $stmt->fetch();
    if (!$testimonial) {
        header("Location: list.php");
        exit();
    }
} catch (Exception $e) {
    $error = "Failed to load testimonial.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name = trim($_POST['name']);
        $designation = trim($_POST['designation']);
        $testimonial_text = trim($_POST['testimonial_text']);
        $rating = intval($_POST['rating']);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $sort_order = intval($_POST['sort_order']);
        $remove_image = isset($_POST['remove_image']);
        
        if (empty($name)) {
            $error = "Name is required!";
        } elseif (empty($testimonial_text)) {
            $error = "Testimonial text is required!";
        } elseif ($rating < 1 || $rating > 5) {
            $error = "Rating must be between 1 and 5!";
        } else {
            $image = $testimonial['image'];
            
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = ROOT_DIR . 'uploads/testimonials/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                $max_size = 2 * 1024 * 1024;
                
                if (!in_array($_FILES['image']['type'], $allowed_types)) {
                    $error = "Only JPG, PNG, GIF, and WebP images are allowed!";
                } elseif ($_FILES['image']['size'] > $max_size) {
                    $error = "Image size must be less than 2MB!";
                } else {
                    if ($image && file_exists($upload_dir . $image)) {
                        unlink($upload_dir . $image);
                    }
                    $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                    $filename = 'testimonial_' . time() . '_' . uniqid() . '.' . $extension;
                    $upload_path = $upload_dir . $filename;
                    
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                        $image = $filename;
                    } else {
                        $error = "Failed to upload image!";
                    }
                }
            } elseif ($remove_image && $image) {
                $upload_dir = ROOT_DIR . 'uploads/testimonials/';
                if (file_exists($upload_dir . $image)) {
                    unlink($upload_dir . $image);
                }
                $image = '';
            }
            
            if (empty($error)) {
                $stmt = $pdo->prepare("
                    UPDATE testimonials 
                    SET name = ?, designation = ?, image = ?, testimonial_text = ?, 
                        rating = ?, is_active = ?, sort_order = ?
                    WHERE id = ?
                ");
                $stmt->execute([$name, $designation, $image, $testimonial_text, $rating, $is_active, $sort_order, $id]);

                bhcr_set_flash('admin_testimonials_form', 'success', 'Testimonial updated successfully!');
                header('Location: edit.php?id=' . $id);
                exit();
            }
        }
    } catch (Exception $e) {
        $error = "Failed to update testimonial: " . $e->getMessage();
    }
}

include_once '../../includes/header.php';
?>

<div class="admin-module-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1><i class="fas fa-edit me-2"></i>Edit Testimonial</h1>
            <p>Update testimonial details</p>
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
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" for="name">Name *</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?php echo htmlspecialchars($testimonial['name']); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" for="designation">Designation</label>
                            <input type="text" class="form-control" id="designation" name="designation" 
                                   value="<?php echo htmlspecialchars($testimonial['designation']); ?>">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="testimonial_text">Testimonial Text *</label>
                    <textarea class="form-control" id="testimonial_text" name="testimonial_text" rows="4" required><?php echo htmlspecialchars($testimonial['testimonial_text']); ?></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label" for="rating">Rating *</label>
                    <select class="form-control" id="rating" name="rating" required>
                        <option value="5" <?php echo ($testimonial['rating'] == 5) ? 'selected' : ''; ?>>⭐⭐⭐⭐⭐ - 5 Stars</option>
                        <option value="4" <?php echo ($testimonial['rating'] == 4) ? 'selected' : ''; ?>>⭐⭐⭐⭐ - 4 Stars</option>
                        <option value="3" <?php echo ($testimonial['rating'] == 3) ? 'selected' : ''; ?>>⭐⭐⭐ - 3 Stars</option>
                        <option value="2" <?php echo ($testimonial['rating'] == 2) ? 'selected' : ''; ?>>⭐⭐ - 2 Stars</option>
                        <option value="1" <?php echo ($testimonial['rating'] == 1) ? 'selected' : ''; ?>>⭐ - 1 Star</option>
                    </select>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label" for="image">Profile Image</label>
                    <input type="file" class="form-control-file" id="image" name="image" accept="image/*">
                    <small class="form-text">Leave empty to keep current image</small>
                    
                    <?php if ($testimonial['image']): ?>
                    <div class="form-check mt-2">
                        <input type="checkbox" class="form-check-input" id="remove_image" name="remove_image">
                        <label class="form-check-label" for="remove_image">Remove current image</label>
                    </div>
                    <div class="mt-2">
                        <img src="<?php echo BASE_URL; ?>uploads/testimonials/<?php echo htmlspecialchars($testimonial['image']); ?>" 
                             alt="Profile" style="max-width: 100px; max-height: 100px; border-radius: 50%; object-fit: cover;">
                    </div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="sort_order">Display Order</label>
                    <input type="number" class="form-control" id="sort_order" name="sort_order" 
                           value="<?php echo $testimonial['sort_order']; ?>" min="0" max="100">
                    <small class="form-text">Lower numbers display first</small>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" <?php echo $testimonial['is_active'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-submit">
                <i class="fas fa-save me-2"></i> Update Testimonial
            </button>
            <a href="list.php" class="btn-cancel">
                <i class="fas fa-times me-2"></i> Cancel
            </a>
        </div>
    </form>
</div>

<?php include_once '../../includes/footer.php'; ?>