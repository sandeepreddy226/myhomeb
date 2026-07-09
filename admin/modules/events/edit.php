<?php
define('ROOT_PATH', true);
$page_title = 'Edit Event';
$page_css = ['modules.css'];
$page_js = ['admin-modules.js'];

require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

$error = '';
$flash = bhcr_get_flash('admin_events_form');
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

try {
    $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
    $stmt->execute([$id]);
    $event = $stmt->fetch();
    if (!$event) {
        header("Location: list.php");
        exit();
    }
} catch (Exception $e) {
    $error = "Failed to load event.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $event_title = trim($_POST['event_title']);
        $event_category = trim($_POST['event_category']);
        $short_description = trim($_POST['short_description']);
        $description = trim($_POST['description']);
        $event_date = $event['event_date'];
        $event_time = $event['event_time'];
        $location = $event['location'];
        $venue = $event['venue'];
        $organizer = $event['organizer'];
        $contact_email = $event['contact_email'];
        $contact_phone = $event['contact_phone'];
        $registration_link = $event['registration_link'];
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;
        $status = isset($_POST['status']) ? 1 : 0;
        $sort_order = intval($_POST['sort_order']);
        $remove_image = isset($_POST['remove_image']);
        
        if (empty($event_title)) {
            $error = "Event title is required!";
        } elseif (empty($event_category)) {
            $error = "Event category is required!";
        } else {
            $image = $event['image'];
            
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
                    if ($image && file_exists($upload_dir . $image)) {
                        unlink($upload_dir . $image);
                    }
                    $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                    $filename = 'event_' . time() . '_' . uniqid() . '.' . $extension;
                    $upload_path = $upload_dir . $filename;
                    
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                        $image = $filename;
                    } else {
                        $error = "Failed to upload image!";
                    }
                }
            } elseif ($remove_image && $image) {
                $upload_dir = ROOT_DIR . 'uploads/events/';
                if (file_exists($upload_dir . $image)) {
                    unlink($upload_dir . $image);
                }
                $image = '';
            }
            
            if (empty($error)) {
                $stmt = $pdo->prepare("
                    UPDATE events 
                    SET event_title = ?, event_category = ?, short_description = ?, description = ?,
                        image = ?, event_date = ?, event_time = ?, location = ?, venue = ?,
                        organizer = ?, contact_email = ?, contact_phone = ?, registration_link = ?,
                        is_featured = ?, status = ?, sort_order = ?
                    WHERE id = ?
                ");
                
                $stmt->execute([
                    $event_title, $event_category, $short_description, $description,
                    $image, $event_date, $event_time, $location, $venue,
                    $organizer, $contact_email, $contact_phone, $registration_link,
                    $is_featured, $status, $sort_order, $id
                ]);

                bhcr_set_flash('admin_events_form', 'success', 'Event updated successfully!');
                header('Location: edit.php?id=' . $id);
                exit();
            }
        }
    } catch (Exception $e) {
        $error = "Failed to update event: " . $e->getMessage();
    }
}

include_once '../../includes/header.php';
?>

<div class="admin-module-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1><i class="fas fa-edit me-2"></i>Edit Event</h1>
            <p>Update event details</p>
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
                           value="<?php echo htmlspecialchars($event['event_title']); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="event_category">Category *</label>
                    <select class="form-control" id="event_category" name="event_category" required>
                        <option value="">Select Category</option>
                        <option value="Health Camp" <?php echo ($event['event_category'] == 'Health Camp') ? 'selected' : ''; ?>>Health Camp</option>
                        <option value="Blood Donation" <?php echo ($event['event_category'] == 'Blood Donation') ? 'selected' : ''; ?>>Blood Donation</option>
                        <option value="Awareness" <?php echo ($event['event_category'] == 'Awareness') ? 'selected' : ''; ?>>Awareness</option>
                        <option value="Youth Program" <?php echo ($event['event_category'] == 'Youth Program') ? 'selected' : ''; ?>>Youth Program</option>
                        <option value="Volunteer" <?php echo ($event['event_category'] == 'Volunteer') ? 'selected' : ''; ?>>Volunteer</option>
                        <option value="Mother Care" <?php echo ($event['event_category'] == 'Mother Care') ? 'selected' : ''; ?>>Mother Care</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="short_description">Short Description</label>
                    <textarea class="form-control" id="short_description" name="short_description" rows="2"><?php echo htmlspecialchars($event['short_description']); ?></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="8" placeholder="Enter event details (date, time, location, contact info, etc.)"><?php echo htmlspecialchars($event['description']); ?></textarea>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label" for="image">Event Image</label>
                    <input type="file" class="form-control-file" id="image" name="image" accept="image/*">
                    <small class="form-text">Leave empty to keep current image</small>
                    
                    <?php if ($event['image']): ?>
                    <div class="form-check mt-2">
                        <input type="checkbox" class="form-check-input" id="remove_image" name="remove_image">
                        <label class="form-check-label" for="remove_image">Remove current image</label>
                    </div>
                    <div class="mt-2">
                        <img src="<?php echo BASE_URL; ?>uploads/events/<?php echo htmlspecialchars($event['image']); ?>" 
                             alt="Current event" style="max-width: 100%; max-height: 150px;">
                    </div>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label class="form-label" for="sort_order">Display Order</label>
                    <input type="number" class="form-control" id="sort_order" name="sort_order" 
                           value="<?php echo $event['sort_order']; ?>" min="0">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Featured</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" <?php echo $event['is_featured'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_featured">Show as featured</label>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Status</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="status" name="status" <?php echo $event['status'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="status">Active</label>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-submit">
                <i class="fas fa-save me-2"></i> Update Event
            </button>
            <a href="list.php" class="btn-cancel">
                <i class="fas fa-times me-2"></i> Cancel
            </a>
        </div>
    </form>
</div>

<?php include_once '../../includes/footer.php'; ?>