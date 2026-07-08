<?php
define('ROOT_PATH', true);
$page_title = 'Site Settings';
$page_css = ['modules.css'];
$page_js = ['admin-modules.js'];

require_once '../../config/constants.php';
require_once '../../config/db.php';
require_once '../../includes/auth_check.php';

if (!function_exists('bhcr_normalize_map_embed_input')) {
    function bhcr_normalize_map_embed_input(string $value, string $fallbackAddress = ''): string
    {
        $value = trim(html_entity_decode($value, ENT_QUOTES, 'UTF-8'));
        $fallbackAddress = trim(html_entity_decode($fallbackAddress, ENT_QUOTES, 'UTF-8'));

        if ($value === '') {
            return $fallbackAddress !== ''
                ? 'https://www.google.com/maps?q=' . rawurlencode($fallbackAddress) . '&output=embed'
                : '';
        }

        if (stripos($value, '<iframe') !== false && preg_match('/src\s*=\s*([\'"])(.*?)\1/i', $value, $matches)) {
            $value = trim(html_entity_decode($matches[2], ENT_QUOTES, 'UTF-8'));
        }

        if (substr($value, 0, 2) === '//') {
            $value = 'https:' . $value;
        }

        if (!filter_var($value, FILTER_VALIDATE_URL)) {
            return '';
        }

        $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));
        if (!in_array($scheme, ['http', 'https'], true)) {
            return '';
        }

        $parts = parse_url($value);
        $host = strtolower((string) ($parts['host'] ?? ''));
        $path = (string) ($parts['path'] ?? '');

        $isGoogleMapsHost = $host !== '' && (
            preg_match('/(^|\.)google\.[a-z.]+$/i', $host) === 1
            || in_array($host, ['maps.app.goo.gl', 'goo.gl'], true)
        );

        if (!$isGoogleMapsHost) {
            return $fallbackAddress !== ''
                ? 'https://www.google.com/maps?q=' . rawurlencode($fallbackAddress) . '&output=embed'
                : '';
        }

        parse_str((string) ($parts['query'] ?? ''), $queryParams);

        if (stripos($path, '/maps/embed') !== false || (($queryParams['output'] ?? '') === 'embed')) {
            return $value;
        }

        $mapQuery = trim((string) ($queryParams['q'] ?? $queryParams['query'] ?? ''));

        if ($mapQuery === '' && preg_match('~/(?:maps/)?(?:place|search)/([^/?]+)~i', $path, $matches)) {
            $mapQuery = trim(str_replace('+', ' ', urldecode($matches[1])));
        }

        if ($mapQuery !== '') {
            return 'https://www.google.com/maps?q=' . rawurlencode($mapQuery) . '&output=embed';
        }

        if (in_array($host, ['maps.app.goo.gl', 'goo.gl'], true)) {
            return $fallbackAddress !== ''
                ? 'https://www.google.com/maps?q=' . rawurlencode($fallbackAddress) . '&output=embed'
                : '';
        }

        $queryParams['output'] = 'embed';
        $normalizedPath = $path !== '' ? $path : '/maps';
        $normalizedQuery = http_build_query($queryParams, '', '&', PHP_QUERY_RFC3986);

        return 'https://www.google.com' . $normalizedPath . ($normalizedQuery !== '' ? '?' . $normalizedQuery : '');
    }
}

$error = '';
$flash = bhcr_get_flash('admin_settings');

// Get current settings
$stmt = $pdo->query("SELECT * FROM site_settings LIMIT 1");
$settings = $stmt->fetch();

if (!$settings) {
    // Insert default record
    $stmt = $pdo->prepare("
        INSERT INTO site_settings (site_name, created_at) 
        VALUES ('My Website', NOW())
    ");
    $stmt->execute();
    $stmt = $pdo->query("SELECT * FROM site_settings LIMIT 1");
    $settings = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Text fields
        $site_name = trim($_POST['site_name']);
        $site_description = trim($_POST['site_description']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $address = trim($_POST['address']);
        $raw_google_map_link = trim($_POST['google_map_link'] ?? '');
        $google_map_link = $raw_google_map_link === ''
            ? ''
            : bhcr_normalize_map_embed_input($raw_google_map_link, $address);
        $facebook = trim($_POST['facebook']);
        $instagram = trim($_POST['instagram']);
        $twitter = trim($_POST['twitter']);
        $linkedin = trim($_POST['linkedin']);
        $youtube = trim($_POST['youtube']);
        $pinterest = trim($_POST['pinterest']);
        $meta_title = trim($_POST['meta_title']);
        $meta_description = trim($_POST['meta_description']);
        $meta_keywords = trim($_POST['meta_keywords']);
        $analytics_code = trim($_POST['analytics_code']);

        if ($raw_google_map_link !== '' && $google_map_link === '') {
            throw new InvalidArgumentException('Please paste a valid Google Maps link, share link, place link, or iframe code.');
        }
        
        // File uploads
        $upload_dir = ROOT_DIR . 'uploads/settings/';

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $site_logo = $settings['site_logo'];
        $favicon = $settings['favicon'];
        $footer_logo = $settings['footer_logo'];
        
        // Handle site logo upload
        if (isset($_FILES['site_logo']) && $_FILES['site_logo']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/jpeg', 'image/png', 'image/svg+xml', 'image/webp'];
            if (in_array($_FILES['site_logo']['type'], $allowed)) {
                $ext = pathinfo($_FILES['site_logo']['name'], PATHINFO_EXTENSION);
                $filename = 'logo.' . $ext;
                // Delete any old logo files with different extensions
                foreach (glob($upload_dir . 'logo.*') as $old) { @unlink($old); }
                move_uploaded_file($_FILES['site_logo']['tmp_name'], $upload_dir . $filename);
                $site_logo = $filename;
            }
        }
        
        // Handle favicon upload
        if (isset($_FILES['favicon']) && $_FILES['favicon']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/x-icon', 'image/vnd.microsoft.icon', 'image/png'];
            if (in_array($_FILES['favicon']['type'], $allowed)) {
                $ext = pathinfo($_FILES['favicon']['name'], PATHINFO_EXTENSION);
                $filename = 'favicon.' . $ext;
                foreach (glob($upload_dir . 'favicon.*') as $old) { @unlink($old); }
                move_uploaded_file($_FILES['favicon']['tmp_name'], $upload_dir . $filename);
                $favicon = $filename;
            }
        }
        
        // Handle footer logo upload
        if (isset($_FILES['footer_logo']) && $_FILES['footer_logo']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/jpeg', 'image/png', 'image/svg+xml', 'image/webp'];
            if (in_array($_FILES['footer_logo']['type'], $allowed)) {
                $ext = pathinfo($_FILES['footer_logo']['name'], PATHINFO_EXTENSION);
                $filename = 'footer_logo.' . $ext;
                foreach (glob($upload_dir . 'footer_logo.*') as $old) { @unlink($old); }
                move_uploaded_file($_FILES['footer_logo']['tmp_name'], $upload_dir . $filename);
                $footer_logo = $filename;
            }
        }
        
        // Remove logo checkbox
        if (isset($_POST['remove_site_logo'])) {
            if ($site_logo && file_exists($upload_dir . $site_logo)) {
                unlink($upload_dir . $site_logo);
            }
            $site_logo = '';
        }
        
        if (isset($_POST['remove_favicon'])) {
            if ($favicon && file_exists($upload_dir . $favicon)) {
                unlink($upload_dir . $favicon);
            }
            $favicon = '';
        }
        
        if (isset($_POST['remove_footer_logo'])) {
            if ($footer_logo && file_exists($upload_dir . $footer_logo)) {
                unlink($upload_dir . $footer_logo);
            }
            $footer_logo = '';
        }
        
        // Update database
        $stmt = $pdo->prepare("
            UPDATE site_settings SET
                site_logo = ?,
                favicon = ?,
                footer_logo = ?,
                site_name = ?,
                site_description = ?,
                email = ?,
                phone = ?,
                address = ?,
                google_map_link = ?,
                facebook = ?,
                instagram = ?,
                twitter = ?,
                linkedin = ?,
                youtube = ?,
                pinterest = ?,
                meta_title = ?,
                meta_description = ?,
                meta_keywords = ?,
                analytics_code = ?,
                updated_at = NOW()
            WHERE id = ?
        ");
        
        $stmt->execute([
            $site_logo,
            $favicon,
            $footer_logo,
            $site_name,
            $site_description,
            $email,
            $phone,
            $address,
            $google_map_link,
            $facebook,
            $instagram,
            $twitter,
            $linkedin,
            $youtube,
            $pinterest,
            $meta_title,
            $meta_description,
            $meta_keywords,
            $analytics_code,
            $settings['id']
        ]);

        bhcr_set_flash('admin_settings', 'success', 'Settings updated successfully!');
        header('Location: index.php');
        exit();
        
    } catch (Exception $e) {
        $error = "Failed to update settings: " . $e->getMessage();
    }
}

include_once '../../includes/header.php';
?>

<div class="admin-module-header">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <h1><i class="fas fa-cog me-2"></i>Site Settings</h1>
            <p>Manage your website configuration</p>
        </div>
    </div>
</div>

<?php if ($error): ?>
<div class="module-alert module-alert-error">
    <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
</div>
<?php endif; ?>

<?php if ($flash && ($flash['type'] ?? '') === 'success'): ?>
<div class="module-alert module-alert-success">
    <i class="fas fa-check-circle me-2"></i> <?php echo htmlspecialchars($flash['message'] ?? ''); ?>
</div>
<?php endif; ?>

<div class="admin-module-form">
    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-8">
                <!-- Basic Information -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Basic Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label class="form-label">Site Name *</label>
                            <input type="text" class="form-control" name="site_name" 
                                   value="<?php echo htmlspecialchars($settings['site_name']); ?>" required>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label class="form-label">Footer Description</label>
                            <textarea class="form-control" name="site_description" rows="3"><?php echo htmlspecialchars($settings['site_description']); ?></textarea>
                            <small class="text-muted">This text appears in the website footer.</small>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Information -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-address-book me-2"></i>Contact Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" 
                                           value="<?php echo htmlspecialchars($settings['email']); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="text" class="form-control" name="phone" 
                                           value="<?php echo htmlspecialchars($settings['phone']); ?>">
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" rows="3"><?php echo htmlspecialchars($settings['address']); ?></textarea>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Google Map Embed Link</label>
                            <textarea class="form-control" name="google_map_link" rows="3" placeholder="Paste your Google Maps embed URL or full iframe code"><?php echo htmlspecialchars($settings['google_map_link'] ?? ''); ?></textarea>
                            <small class="text-muted">You can paste a Google Maps embed URL, share link, place link, or full iframe code. The system will convert it into an embeddable map URL automatically.</small>
                        </div>
                    </div>
                </div>
                
                <!-- Social Media -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-share-alt me-2"></i>Social Media Links</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Facebook URL</label>
                                    <input type="url" class="form-control" name="facebook" 
                                           value="<?php echo htmlspecialchars($settings['facebook']); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Instagram URL</label>
                                    <input type="url" class="form-control" name="instagram" 
                                           value="<?php echo htmlspecialchars($settings['instagram']); ?>">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Twitter URL</label>
                                    <input type="url" class="form-control" name="twitter" 
                                           value="<?php echo htmlspecialchars($settings['twitter']); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">LinkedIn URL</label>
                                    <input type="url" class="form-control" name="linkedin" 
                                           value="<?php echo htmlspecialchars($settings['linkedin']); ?>">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">YouTube URL</label>
                                    <input type="url" class="form-control" name="youtube" 
                                           value="<?php echo htmlspecialchars($settings['youtube']); ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Pinterest URL</label>
                                    <input type="url" class="form-control" name="pinterest" 
                                           value="<?php echo htmlspecialchars($settings['pinterest']); ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- SEO Settings -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-search me-2"></i>SEO Settings</h5>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label class="form-label">Meta Title (max 60 chars)</label>
                            <input type="text" class="form-control" name="meta_title" 
                                   value="<?php echo htmlspecialchars($settings['meta_title']); ?>"
                                   maxlength="60">
                            <small class="text-muted"><?php echo strlen($settings['meta_title'] ?? ''); ?>/60 characters</small>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label class="form-label">Meta Description (max 160 chars)</label>
                            <textarea class="form-control" name="meta_description" rows="3" maxlength="160"><?php echo htmlspecialchars($settings['meta_description']); ?></textarea>
                            <small class="text-muted"><?php echo strlen($settings['meta_description'] ?? ''); ?>/160 characters</small>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label class="form-label">Meta Keywords</label>
                            <input type="text" class="form-control" name="meta_keywords" 
                                   value="<?php echo htmlspecialchars($settings['meta_keywords']); ?>">
                            <small class="text-muted">Separate keywords with commas</small>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label class="form-label">Google Analytics Code</label>
                            <textarea class="form-control" name="analytics_code" rows="4"><?php echo htmlspecialchars($settings['analytics_code']); ?></textarea>
                            <small class="text-muted">Paste your Google Analytics or other tracking code</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <!-- Logo Uploads -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-images me-2"></i>Logo & Favicon</h5>
                    </div>
                    <div class="card-body">
                        <!-- Site Logo -->
                        <div class="form-group mb-4">
                            <label class="form-label">Site Logo</label>
                            <input type="file" class="form-control-file mb-2" name="site_logo" accept="image/*">
                            <?php if ($settings['site_logo']): ?>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="remove_site_logo" name="remove_site_logo">
                                <label class="form-check-label" for="remove_site_logo">Remove current logo</label>
                            </div>
                            <div class="module-image-preview">
                                <img src="<?php echo BASE_URL; ?>uploads/settings/<?php echo $settings['site_logo']; ?>" alt="Site Logo" style="max-height: 80px;">
                            </div>
                            <?php else: ?>
                            <div class="module-image-preview-placeholder">
                                <i class="fas fa-image fa-2x mb-2"></i>
                                <p>No logo uploaded</p>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Favicon -->
                        <div class="form-group mb-4">
                            <label class="form-label">Favicon</label>
                            <input type="file" class="form-control-file mb-2" name="favicon" accept=".ico,image/x-icon,image/png">
                            <?php if ($settings['favicon']): ?>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="remove_favicon" name="remove_favicon">
                                <label class="form-check-label" for="remove_favicon">Remove current favicon</label>
                            </div>
                            <div class="module-image-preview">
                                <img src="<?php echo BASE_URL; ?>uploads/settings/<?php echo $settings['favicon']; ?>" alt="Favicon" style="max-height: 80px;">
                            </div>
                            <?php else: ?>
                            <div class="module-image-preview-placeholder">
                                <i class="fas fa-image fa-2x mb-2"></i>
                                <p>No favicon uploaded</p>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Footer Logo -->
                        <div class="form-group">
                            <label class="form-label">Footer Logo</label>
                            <input type="file" class="form-control-file mb-2" name="footer_logo" accept="image/*">
                            <?php if ($settings['footer_logo']): ?>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" id="remove_footer_logo" name="remove_footer_logo">
                                <label class="form-check-label" for="remove_footer_logo">Remove current footer logo</label>
                            </div>
                            <div class="module-image-preview">
                                <img src="<?php echo BASE_URL; ?>uploads/settings/<?php echo $settings['footer_logo']; ?>" alt="Footer Logo" style="max-height: 80px;">
                            </div>
                            <?php else: ?>
                            <div class="module-image-preview-placeholder">
                                <i class="fas fa-image fa-2x mb-2"></i>
                                <p>No footer logo uploaded</p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-submit">
                <i class="fas fa-save me-2"></i> Save Settings
            </button>
        </div>
    </form>
</div>

<script>
// Character counters for SEO fields
document.querySelector('input[name="meta_title"]').addEventListener('input', function() {
    const counter = this.nextElementSibling;
    counter.textContent = this.value.length + '/60 characters';
});

document.querySelector('textarea[name="meta_description"]').addEventListener('input', function() {
    const counter = this.nextElementSibling;
    counter.textContent = this.value.length + '/160 characters';
});

// Image preview
document.querySelectorAll('input[type="file"][accept*="image"]').forEach(input => {
    input.addEventListener('change', function(e) {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = input.closest('.form-group').querySelector('.module-image-preview, .module-image-preview-placeholder');
                if (preview) {
                    preview.innerHTML = `<img src="${e.target.result}" alt="Preview" style="max-height: 80px;">`;
                }
            };
            reader.readAsDataURL(this.files[0]);
        }
    });
});
</script>
<style>
.admin-module-form .form-control-file {
    width: 100%;
    max-width: 100%;
}

.admin-module-form .form-group {
    overflow: hidden;
}

.module-image-preview {
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 10px;
    text-align: center;
    background: #f9fafb;
    margin-top: 10px;
}

.module-image-preview img {
    max-width: 100%;
    height: auto;
}

.module-image-preview-placeholder {
    border: 2px dashed #d1d5db;
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    color: #9ca3af;
}

.module-image-preview-placeholder i {
    color: #9ca3af;
}
</style>
<?php include_once '../../includes/footer.php'; ?>
