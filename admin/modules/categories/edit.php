<?php
define('ROOT_PATH', true);
// Set page title and assets
$page_title = 'Edit Category';
$page_css = ['modules.css'];
$page_js = ['admin-modules.js'];

// Include configuration
require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

$error = '';
$flash = bhcr_get_flash('admin_categories_form');

// Get category ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch category data
try {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    $category = $stmt->fetch();
    
    if (!$category) {
        header("Location: list.php");
        exit();
    }
} catch (Exception $e) {
    $error = "Failed to load category: " . $e->getMessage();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $category_name = trim($_POST['category_name']);
        $order_no = intval($_POST['order_no']);
        $status = isset($_POST['status']) ? 1 : 0;
        
        // Validate
        if (empty($category_name)) {
            $error = "Category name is required!";
        } else {
            // Check if category name exists (excluding current)
            $stmt = $pdo->prepare("SELECT id FROM categories WHERE category_name = ? AND id != ?");
            $stmt->execute([$category_name, $id]);
            if ($stmt->fetch()) {
                $error = "Category name already exists!";
            } else {
                // Update database
                $stmt = $pdo->prepare("
                    UPDATE categories 
                    SET category_name = ?, order_no = ?, status = ?
                    WHERE id = ?
                ");
                
                $stmt->execute([
                    $category_name,
                    $order_no,
                    $status,
                    $id
                ]);

                bhcr_set_flash('admin_categories_form', 'success', 'Category updated successfully!');
                header('Location: edit.php?id=' . $id);
                exit();
            }
        }
    } catch (Exception $e) {
        $error = "Failed to update category: " . $e->getMessage();
    }
}

include_once '../../includes/header.php';
?>

<div class="admin-module-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1><i class="fas fa-edit me-2"></i>Edit Category</h1>
            <p>Update category details</p>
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
    <form method="POST">
        <div class="row">
            <div class="col-md-8">
                <div class="form-group">
                    <label class="form-label" for="category_name">Category Name *</label>
                    <input type="text" class="form-control" id="category_name" name="category_name" 
                           value="<?php echo htmlspecialchars($category['category_name']); ?>" 
                           required placeholder="Enter category name">
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group">
                    <label class="form-label" for="order_no">Display Order</label>
                    <input type="number" class="form-control" id="order_no" name="order_no" 
                           value="<?php echo $category['order_no']; ?>" 
                           min="0" max="100">
                    <small class="form-text">Lower numbers display first</small>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="status" name="status" <?php echo ((int)$category['status'] === 1) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="status">Active</label>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-submit">
                <i class="fas fa-save me-2"></i> Update Category
            </button>
            <a href="list.php" class="btn-cancel">
                <i class="fas fa-times me-2"></i> Cancel
            </a>
        </div>
    </form>
</div>

<?php include_once '../../includes/footer.php'; ?>
