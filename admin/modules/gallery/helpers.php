<?php
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', true);
}

if (!function_exists('bhcr_gallery_upload_dir')) {
    function bhcr_gallery_upload_dir(): string
    {
        return ROOT_DIR . 'uploads/gallery/';
    }
}

if (!function_exists('bhcr_gallery_is_uploaded_path')) {
    function bhcr_gallery_is_uploaded_path(?string $path): bool
    {
        $normalized = ltrim(str_replace('\\', '/', (string) $path), '/');
        return strpos($normalized, 'uploads/gallery/') === 0;
    }
}

if (!function_exists('bhcr_gallery_public_url')) {
    function bhcr_gallery_public_url(?string $path): string
    {
        $normalized = trim(str_replace('\\', '/', (string) $path));
        if ($normalized === '') {
            return '';
        }

        if (preg_match('/^https?:\/\//i', $normalized)) {
            return $normalized;
        }

        return BASE_URL . ltrim($normalized, '/');
    }
}

if (!function_exists('bhcr_gallery_delete_uploaded_image')) {
    function bhcr_gallery_delete_uploaded_image(?string $path): void
    {
        if (!bhcr_gallery_is_uploaded_path($path)) {
            return;
        }

        $filePath = ROOT_DIR . ltrim(str_replace('\\', '/', (string) $path), '/');
        if (is_file($filePath)) {
            unlink($filePath);
        }
    }
}

if (!function_exists('bhcr_gallery_store_uploaded_image')) {
    function bhcr_gallery_store_uploaded_image(array $file, string &$error = ''): ?string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $error = 'Gallery image is required.';
            return null;
        }

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize = 5 * 1024 * 1024;

        if (!in_array($file['type'], $allowedTypes, true)) {
            $error = 'Only JPG, PNG, GIF, and WebP images are allowed.';
            return null;
        }

        if (($file['size'] ?? 0) > $maxSize) {
            $error = 'Image size must be less than 5MB.';
            return null;
        }

        $uploadDir = bhcr_gallery_upload_dir();
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $extension = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
        if ($extension === '') {
            $extension = 'jpg';
        }

        $filename = 'gallery_' . time() . '_' . uniqid() . '.' . $extension;
        $targetPath = $uploadDir . $filename;

        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            $error = 'Failed to upload image.';
            return null;
        }

        return 'uploads/gallery/' . $filename;
    }
}
