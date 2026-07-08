<?php
define('ROOT_PATH', true);
$page_title = 'Add New Activity';
$page_css = ['modules.css'];
$page_js = ['admin-modules.js'];

require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

$error = '';
$flash = bhcr_get_flash('admin_activities_form');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $activity_title = trim($_POST['activity_title']);
        $activity_category = trim($_POST['activity_category']);
        $short_description = trim($_POST['short_description']);
        $description = trim($_POST['description']);
        $start_date = trim($_POST['start_date']);
        $end_date = trim($_POST['end_date']);
        $location = trim($_POST['location']);
        $impact_number = trim($_POST['impact_number']);
        $impact_label = trim($_POST['impact_label']);
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;
        $status = isset($_POST['status']) ? 1 : 0;
        $sort_order = intval($_POST['sort_order']);
        
        if (empty($activity_title)) {
            $error = "Activity title is required!";
        } elseif (empty($activity_category)) {
            $error = "Activity category is required!";
        } else {
            $image = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = ROOT_DIR . 'uploads/activities/';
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
                    $filename = 'activity_' . time() . '_' . uniqid() . '.' . $extension;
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
                    INSERT INTO activities (
                        activity_title, activity_category, short_description, description, 
                        image, start_date, end_date, location, 
                        impact_number, impact_label, is_featured, status, sort_order, created_at
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
                ");
                
                $stmt->execute([
                    $activity_title,
                    $activity_category,
                    $short_description,
                    $description,
                    $image,
                    $start_date,
                    $end_date,
                    $location,
                    $impact_number,
                    $impact_label,
                    $is_featured,
                    $status,
                    $sort_order
                ]);

                bhcr_set_flash('admin_activities_form', 'success', 'Activity added successfully!');
                header('Location: list.php');
                exit();
            }
        }
    } catch (Exception $e) {
        $error = "Failed to add activity: " . $e->getMessage();
    }
}

include_once '../../includes/header.php';
?>

<div class="admin-module-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1><i class="fas fa-plus-circle me-2"></i>Add New Activity</h1>
            <p>Create a new activity or initiative for your website</p>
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
                    <label class="form-label" for="activity_title">Activity Title *</label>
                    <input type="text" class="form-control" id="activity_title" name="activity_title" 
                           value="<?php echo htmlspecialchars($_POST['activity_title'] ?? ''); ?>" 
                           required placeholder="e.g., Children's Education Support">
                </div>

                <div class="form-group">
                    <label class="form-label" for="activity_category">Category *</label>
                    <select class="form-control" id="activity_category" name="activity_category" required>
                        <option value="">Select Category</option>
                        <option value="Education" <?php echo (($_POST['activity_category'] ?? '') == 'Education') ? 'selected' : ''; ?>>Education</option>
                        <option value="Food Security" <?php echo (($_POST['activity_category'] ?? '') == 'Food Security') ? 'selected' : ''; ?>>Food Security</option>
                        <option value="Elderly Care" <?php echo (($_POST['activity_category'] ?? '') == 'Elderly Care') ? 'selected' : ''; ?>>Elderly Care</option>
                        <option value="Health & Hygiene" <?php echo (($_POST['activity_category'] ?? '') == 'Health & Hygiene') ? 'selected' : ''; ?>>Health & Hygiene</option>
                        <option value="Environment" <?php echo (($_POST['activity_category'] ?? '') == 'Environment') ? 'selected' : ''; ?>>Environment</option>
                        <option value="Skill Development" <?php echo (($_POST['activity_category'] ?? '') == 'Skill Development') ? 'selected' : ''; ?>>Skill Development</option>
                        <option value="Women Empowerment" <?php echo (($_POST['activity_category'] ?? '') == 'Women Empowerment') ? 'selected' : ''; ?>>Women Empowerment</option>
                        <option value="Community Care" <?php echo (($_POST['activity_category'] ?? '') == 'Community Care') ? 'selected' : ''; ?>>Community Care</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="short_description">Short Description</label>
                    <textarea class="form-control" id="short_description" name="short_description" 
                              rows="2" placeholder="Brief description of the activity"><?php echo htmlspecialchars($_POST['short_description'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Full Description</label>
                    <textarea class="form-control" id="description" name="description" 
                              rows="5" placeholder="Detailed description of the activity"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" for="start_date">Start Date</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" 
                                   value="<?php echo htmlspecialchars($_POST['start_date'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" for="end_date">End Date</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" 
                                   value="<?php echo htmlspecialchars($_POST['end_date'] ?? ''); ?>">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="location">Location</label>
                    <input type="text" class="form-control" id="location" name="location" 
                           value="<?php echo htmlspecialchars($_POST['location'] ?? ''); ?>" 
                           placeholder="e.g., Various Locations">
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" for="impact_number">Impact Number</label>
                            <input type="text" class="form-control" id="impact_number" name="impact_number" 
                                   value="<?php echo htmlspecialchars($_POST['impact_number'] ?? ''); ?>" 
                                   placeholder="e.g., 500+">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" for="impact_label">Impact Label</label>
                            <input type="text" class="form-control" id="impact_label" name="impact_label" 
                                   value="<?php echo htmlspecialchars($_POST['impact_label'] ?? ''); ?>" 
                                   placeholder="e.g., Children Educated">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label" for="image">Activity Image</label>
                    <input type="file" class="form-control-file" id="image" name="image" 
                           accept="image/*">
                    <small class="form-text">Recommended size: 800x600px, Max: 5MB</small>
                </div>

                <div class="form-group">
                    <label class="form-label" for="sort_order">Display Order</label>
                    <input type="number" class="form-control" id="sort_order" name="sort_order" 
                           value="<?php echo $_POST['sort_order'] ?? '0'; ?>" 
                           min="0" max="100">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Featured Activity</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" <?php echo (($_POST['is_featured'] ?? '0') == '1') ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_featured">Show as featured</label>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Status</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="status" name="status" <?php echo (($_POST['status'] ?? '1') == '1') ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="status">Active</label>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-submit">
                <i class="fas fa-save me-2"></i> Add Activity
            </button>
            <a href="list.php" class="btn-cancel">
                <i class="fas fa-times me-2"></i> Cancel
            </a>
        </div>
    </form>
</div>

<?php include_once '../../includes/footer.php'; ?>