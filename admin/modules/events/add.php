<?php
define('ROOT_PATH', true);
$page_title = 'Add New Event';
$page_css = ['modules.css'];
$page_js = ['admin-modules.js'];

require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

$error = '';
$flash = bhcr_get_flash('admin_events_form');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $event_title = trim($_POST['event_title']);
        $event_category = trim($_POST['event_category']);
        $short_description = trim($_POST['short_description']);
        $description = trim($_POST['description']);
        $event_date = date('Y-m-d H:i:s');
        $event_time = '';
        $location = '';
        $venue = '';
        $organizer = '';
        $contact_email = '';
        $contact_phone = '';
        $registration_link = '';
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;
        $status = isset($_POST['status']) ? 1 : 0;
        $sort_order = intval($_POST['sort_order']);
        
        if (empty($event_title)) {
            $error = "Event title is required!";
        } elseif (empty($event_category)) {
            $error = "Event category is required!";
        } else {
            $image = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = ROOT_DIR . 'uploads/events/';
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
                    $filename = 'event_' . time() . '_' . uniqid() . '.' . $extension;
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
                    INSERT INTO events (
                        event_title, event_category, short_description, description, 
                        image, event_date, event_time, location, venue, 
                        organizer, contact_email, contact_phone, registration_link,
                        is_featured, status, sort_order, created_at
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
                ");
                
                $stmt->execute([
                    $event_title, $event_category, $short_description, $description,
                    $image, $event_date, $event_time, $location, $venue,
                    $organizer, $contact_email, $contact_phone, $registration_link,
                    $is_featured, $status, $sort_order
                ]);

                bhcr_set_flash('admin_events_form', 'success', 'Event added successfully!');
                header('Location: list.php');
                exit();
            }
        }
    } catch (Exception $e) {
        $error = "Failed to add event: " . $e->getMessage();
    }
}

include_once '../../includes/header.php';
?>

<div class="admin-module-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1><i class="fas fa-plus-circle me-2"></i>Add New Event</h1>
            <p>Create a new event for your website</p>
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
                    <label class="form-label" for="event_title">Event Title *</label>
                    <input type="text" class="form-control" id="event_title" name="event_title" 
                           value="<?php echo htmlspecialchars($_POST['event_title'] ?? ''); ?>" 
                           required placeholder="e.g., Free Medical Camp">
                </div>

                <div class="form-group">
                    <label class="form-label" for="event_category">Category *</label>
                    <select class="form-control" id="event_category" name="event_category" required>
                        <option value="">Select Category</option>
                        <option value="Health Camp">Health Camp</option>
                        <option value="Blood Donation">Blood Donation</option>
                        <option value="Awareness">Awareness</option>
                        <option value="Youth Program">Youth Program</option>
                        <option value="Volunteer">Volunteer</option>
                        <option value="Mother Care">Mother Care</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="short_description">Short Description</label>
                    <textarea class="form-control" id="short_description" name="short_description" 
                              rows="2" placeholder="Brief description"><?php echo htmlspecialchars($_POST['short_description'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Description</label>
                    <textarea class="form-control" id="description" name="description" 
                              rows="8" placeholder="Enter event details (date, time, location, contact info, etc.)"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label" for="image">Event Image</label>
                    <input type="file" class="form-control-file" id="image" name="image" accept="image/*">
                    <small class="form-text">Recommended: 800x600px, Max: 5MB</small>
                </div>

                <div class="form-group">
                    <label class="form-label" for="sort_order">Display Order</label>
                    <input type="number" class="form-control" id="sort_order" name="sort_order" 
                           value="<?php echo $_POST['sort_order'] ?? '0'; ?>" min="0">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Featured</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured">
                        <label class="form-check-label" for="is_featured">Show as featured</label>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Status</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="status" name="status" checked>
                        <label class="form-check-label" for="status">Active</label>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-submit">
                <i class="fas fa-save me-2"></i> Add Event
            </button>
            <a href="list.php" class="btn-cancel">
                <i class="fas fa-times me-2"></i> Cancel
            </a>
        </div>
    </form>
</div>

<?php include_once '../../includes/footer.php'; ?>