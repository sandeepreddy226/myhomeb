<?php
define('ROOT_PATH', true);
$page_title = 'Add New Testimonial';
$page_css = ['modules.css'];
$page_js = ['admin-modules.js'];

require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

$error = '';
$flash = bhcr_get_flash('admin_testimonials_form');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name = trim($_POST['name']);
        $designation = trim($_POST['designation']);
        $testimonial_text = trim($_POST['testimonial_text']);
        $rating = intval($_POST['rating']);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $sort_order = intval($_POST['sort_order']);
        
        if (empty($name)) {
            $error = "Name is required!";
        } elseif (empty($testimonial_text)) {
            $error = "Testimonial text is required!";
        } elseif ($rating < 1 || $rating > 5) {
            $error = "Rating must be between 1 and 5!";
        } else {
            $image = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = ROOT_DIR . 'uploads/testimonials/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                $max_size = 2 * 1024 * 1024; // 2MB
                
                if (!in_array($_FILES['image']['type'], $allowed_types)) {
                    $error = "Only JPG, PNG, GIF, and WebP images are allowed!";
                } elseif ($_FILES['image']['size'] > $max_size) {
                    $error = "Image size must be less than 2MB!";
                } else {
                    $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                    $filename = 'testimonial_' . time() . '_' . uniqid() . '.' . $extension;
                    $upload_path = $upload_dir . $filename;
                    
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                        $image = $filename;
                    } else {
                        $error = "Failed to upload image!";
                    }
                }
            }
            
            if (empty($error)) {
                $stmt = $pdo->prepare("
                    INSERT INTO testimonials (name, designation, image, testimonial_text, rating, is_active, sort_order, created_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
                ");
                $stmt->execute([$name, $designation, $image, $testimonial_text, $rating, $is_active, $sort_order]);

                bhcr_set_flash('admin_testimonials_form', 'success', 'Testimonial added successfully!');
                header('Location: list.php');
                exit();
            }
        }
    } catch (Exception $e) {
        $error = "Failed to add testimonial: " . $e->getMessage();
    }
}

include_once '../../includes/header.php';
?>

<div class="admin-module-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1><i class="fas fa-plus-circle me-2"></i>Add New Testimonial</h1>
            <p>Add a new testimonial from a satisfied client or volunteer</p>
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
                                   value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" 
                                   required placeholder="e.g., Ramesh Kumar">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" for="designation">Designation</label>
                            <input type="text" class="form-control" id="designation" name="designation" 
                                   value="<?php echo htmlspecialchars($_POST['designation'] ?? ''); ?>" 
                                   placeholder="e.g., Volunteer">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="testimonial_text">Testimonial Text *</label>
                    <textarea class="form-control" id="testimonial_text" name="testimonial_text" 
                              rows="4" required placeholder="What do they say about your organization?"><?php echo htmlspecialchars($_POST['testimonial_text'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label" for="rating">Rating *</label>
                    <select class="form-control" id="rating" name="rating" required>
                        <option value="5" <?php echo (($_POST['rating'] ?? '5') == '5') ? 'selected' : ''; ?>>⭐⭐⭐⭐⭐ - 5 Stars</option>
                        <option value="4" <?php echo (($_POST['rating'] ?? '') == '4') ? 'selected' : ''; ?>>⭐⭐⭐⭐ - 4 Stars</option>
                        <option value="3" <?php echo (($_POST['rating'] ?? '') == '3') ? 'selected' : ''; ?>>⭐⭐⭐ - 3 Stars</option>
                        <option value="2" <?php echo (($_POST['rating'] ?? '') == '2') ? 'selected' : ''; ?>>⭐⭐ - 2 Stars</option>
                        <option value="1" <?php echo (($_POST['rating'] ?? '') == '1') ? 'selected' : ''; ?>>⭐ - 1 Star</option>
                    </select>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label" for="image">Profile Image</label>
                    <input type="file" class="form-control-file" id="image" name="image" accept="image/*">
                    <small class="form-text">Recommended size: 200x200px, Max: 2MB</small>
                </div>

                <div class="form-group">
                    <label class="form-label" for="sort_order">Display Order</label>
                    <input type="number" class="form-control" id="sort_order" name="sort_order" 
                           value="<?php echo $_POST['sort_order'] ?? '0'; ?>" 
                           min="0" max="100">
                    <small class="form-text">Lower numbers display first</small>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" <?php echo (($_POST['is_active'] ?? '1') == '1') ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-submit">
                <i class="fas fa-save me-2"></i> Add Testimonial
            </button>
            <a href="list.php" class="btn-cancel">
                <i class="fas fa-times me-2"></i> Cancel
            </a>
        </div>
    </form>
</div>

<?php include_once '../../includes/footer.php'; ?>