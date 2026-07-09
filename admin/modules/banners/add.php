<?php
define('ROOT_PATH', true);
$page_title = 'Add New Banner';
$page_css = ['modules.css'];
$page_js = ['admin-modules.js'];

require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

$error = '';
$flash = bhcr_get_flash('admin_banners_form');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $title = trim($_POST['title']);
        $title_highlight = trim($_POST['title_highlight'] ?? '');
        $sub_title = trim($_POST['sub_title']);
        $caption = trim($_POST['caption']);
        $button_text = trim($_POST['button_text']);
        $button_url = trim($_POST['button_url']);
        $sort_order = intval($_POST['sort_order']);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        if (empty($title)) {
            $error = "Title is required!";
        } elseif ($sort_order < 0) {
            $error = "Display order is required!";
        } else {
            $image = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = ROOT_DIR . 'uploads/banners/';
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
                    $filename = 'banner_' . time() . '_' . uniqid() . '.' . $extension;
                    $upload_path = $upload_dir . $filename;
                    
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                        $image = $filename;
                    } else {
                        $error = "Failed to upload image!";
                    }
                }
            } else {
                $error = "Banner image is required!";
            }
            
            if (empty($error)) {
                $stmt = $pdo->prepare("
                    INSERT INTO banners (title, title_highlight, sub_title, caption, button_text, button_url, image, is_active, sort_order, created_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
                ");
                $stmt->execute([$title, $title_highlight ?: null, $sub_title, $caption, $button_text, $button_url, $image, $is_active, $sort_order]);

                bhcr_set_flash('admin_banners_form', 'success', 'Banner added successfully!');
                header('Location: list.php');
                exit();
            }
        }
    } catch (Exception $e) {
        $error = "Failed to add banner: " . $e->getMessage();
    }
}

include_once '../../includes/header.php';
?>

<div class="admin-module-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1><i class="fas fa-plus-circle me-2"></i>Add New Banner</h1>
            <p>Create a new banner for your website homepage</p>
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
                    <label class="form-label" for="title">Banner Title *</label>
                    <input type="text" class="form-control" id="title" name="title" 
                           value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>" 
                           required placeholder="e.g., Together We Build Hope">
                </div>

                <div class="form-group">
                    <label class="form-label" for="title_highlight">Highlighted Text</label>
                    <input type="text" class="form-control" id="title_highlight" name="title_highlight"
                           value="<?php echo htmlspecialchars($_POST['title_highlight'] ?? ''); ?>"
                           placeholder="e.g., Hope">
                    <small class="form-text">This text appears in green. If it is part of the title, only that part is highlighted; otherwise it is added after the title.</small>
                </div>

                <div class="form-group">
                    <label class="form-label" for="sub_title">Sub Title</label>
                    <input type="text" class="form-control" id="sub_title" name="sub_title" 
                           value="<?php echo htmlspecialchars($_POST['sub_title'] ?? ''); ?>" 
                           placeholder="e.g., People Helping People">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="caption">Caption / Description</label>
                    <textarea class="form-control" id="caption" name="caption" 
                              rows="3" placeholder="Enter banner description"><?php echo htmlspecialchars($_POST['caption'] ?? ''); ?></textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" for="button_text">Button Text</label>
                            <input type="text" class="form-control" id="button_text" name="button_text" 
                                   value="<?php echo htmlspecialchars($_POST['button_text'] ?? 'Learn More'); ?>" 
                                   placeholder="e.g., Donate Now">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label" for="button_url">Button URL</label>
                            <input type="text" class="form-control" id="button_url" name="button_url" 
                                   value="<?php echo htmlspecialchars($_POST['button_url'] ?? ''); ?>" 
                                   placeholder="e.g., donate.php">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label" for="image">Banner Image *</label>
                    <input type="file" class="form-control-file" id="image" name="image" 
                           accept="image/*" required>
                    <small class="form-text">Recommended size: 1920x600px, Max: 5MB</small>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="sort_order">Display Order *</label>
                    <input type="number" class="form-control" id="sort_order" name="sort_order" 
                           value="<?php echo $_POST['sort_order'] ?? '0'; ?>" 
                           min="0" max="100" required>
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
                <i class="fas fa-save me-2"></i> Add Banner
            </button>
            <a href="list.php" class="btn-cancel">
                <i class="fas fa-times me-2"></i> Cancel
            </a>
        </div>
    </form>
</div>

<?php include_once '../../includes/footer.php'; ?>