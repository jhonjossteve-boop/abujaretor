<?php
/**
 * Image Helper - upload, validate, resize using GD library
 */

if (!defined('SITE_INIT')) require_once __DIR__ . '/config.php';

class ImageHelper {

    const MAX_WIDTH = 1600;       // Max width for full-size images
    const THUMB_WIDTH = 480;      // Thumbnail width
    const QUALITY = 82;           // JPEG/WebP quality
    const MAX_FILE_SIZE = 8 * 1024 * 1024; // 8MB
    const ALLOWED_MIME = ['image/jpeg', 'image/png', 'image/webp'];
    const ALLOWED_EXT = ['jpg', 'jpeg', 'png', 'webp'];

    /**
     * Process a single uploaded image
     * Returns: ['success' => true, 'path' => 'assets/uploads/xxx.jpg'] OR ['success' => false, 'error' => '...']
     */
    public static function processUpload($file) {
        // Basic upload checks
        if (!isset($file['error']) || is_array($file['error'])) {
            return ['success' => false, 'error' => 'Invalid upload parameters'];
        }
        if ($file['error'] === UPLOAD_ERR_NO_FILE) {
            return ['success' => false, 'error' => 'No file uploaded'];
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'error' => 'Upload error code: ' . $file['error']];
        }
        if ($file['size'] > self::MAX_FILE_SIZE) {
            return ['success' => false, 'error' => 'File too large. Max 8MB.'];
        }

        // Verify file extension
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, self::ALLOWED_EXT, true)) {
            return ['success' => false, 'error' => 'Invalid file type. Allowed: jpg, png, webp'];
        }

        // Verify MIME type using finfo
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        if (!in_array($mime, self::ALLOWED_MIME, true)) {
            return ['success' => false, 'error' => 'Invalid image MIME type: ' . $mime];
        }

        // Verify it is actually an image by trying to read dimensions
        $info = @getimagesize($file['tmp_name']);
        if ($info === false) {
            return ['success' => false, 'error' => 'File is not a valid image'];
        }

        // Ensure GD is available
        if (!extension_loaded('gd')) {
            // Fallback: just move file without resizing
            return self::moveWithoutResize($file, $ext);
        }

        // Generate unique filename
        $filename = self::generateFilename($ext);
        $destPath = UPLOAD_DIR . $filename;

        // Make sure upload dir exists
        if (!is_dir(UPLOAD_DIR)) {
            @mkdir(UPLOAD_DIR, 0755, true);
        }

        // Resize and save
        $resized = self::resizeAndSave($file['tmp_name'], $destPath, $mime);
        if (!$resized) {
            return ['success' => false, 'error' => 'Could not process image'];
        }

        return [
            'success' => true,
            'path' => UPLOAD_URL . $filename,
            'filename' => $filename,
        ];
    }

    /**
     * Move file without resizing (fallback when GD missing)
     */
    private static function moveWithoutResize($file, $ext) {
        $filename = self::generateFilename($ext);
        $destPath = UPLOAD_DIR . $filename;
        if (!is_dir(UPLOAD_DIR)) @mkdir(UPLOAD_DIR, 0755, true);
        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            return ['success' => false, 'error' => 'Failed to save file'];
        }
        @chmod($destPath, 0644);
        return ['success' => true, 'path' => UPLOAD_URL . $filename, 'filename' => $filename];
    }

    /**
     * Generate a unique safe filename
     */
    private static function generateFilename($ext) {
        // Convert jpeg -> jpg for consistency
        if ($ext === 'jpeg') $ext = 'jpg';
        return date('Ymd') . '-' . bin2hex(random_bytes(6)) . '.' . $ext;
    }

    /**
     * Resize image using GD and save to destination
     */
    private static function resizeAndSave($srcPath, $destPath, $mime) {
        // Load source image
        switch ($mime) {
            case 'image/jpeg':
                $src = @imagecreatefromjpeg($srcPath);
                break;
            case 'image/png':
                $src = @imagecreatefrompng($srcPath);
                break;
            case 'image/webp':
                if (!function_exists('imagecreatefromwebp')) {
                    // WebP not supported, just move
                    return @move_uploaded_file($srcPath, $destPath) || @copy($srcPath, $destPath);
                }
                $src = @imagecreatefromwebp($srcPath);
                break;
            default:
                return false;
        }
        if (!$src) return false;

        $srcW = imagesx($src);
        $srcH = imagesy($src);

        // Auto-orient JPEG using EXIF (if available)
        if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
            $exif = @exif_read_data($srcPath);
            if (!empty($exif['Orientation'])) {
                switch ($exif['Orientation']) {
                    case 3: $src = imagerotate($src, 180, 0); break;
                    case 6: $src = imagerotate($src, -90, 0); $tmp = $srcW; $srcW = $srcH; $srcH = $tmp; break;
                    case 8: $src = imagerotate($src, 90, 0); $tmp = $srcW; $srcW = $srcH; $srcH = $tmp; break;
                }
            }
        }

        // Calculate new dimensions
        if ($srcW > self::MAX_WIDTH) {
            $newW = self::MAX_WIDTH;
            $newH = (int) round($srcH * (self::MAX_WIDTH / $srcW));
        } else {
            $newW = $srcW;
            $newH = $srcH;
        }

        // Create destination image
        $dst = imagecreatetruecolor($newW, $newH);

        // Preserve transparency for PNG/WebP
        if ($mime === 'image/png' || $mime === 'image/webp') {
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
            imagefilledrectangle($dst, 0, 0, $newW, $newH, $transparent);
        }

        // Resize
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $srcW, $srcH);

        // Save based on original type
        $saved = false;
        switch ($mime) {
            case 'image/jpeg':
                $saved = imagejpeg($dst, $destPath, self::QUALITY);
                break;
            case 'image/png':
                $saved = imagepng($dst, $destPath, 6); // 0-9 compression
                break;
            case 'image/webp':
                $saved = imagewebp($dst, $destPath, self::QUALITY);
                break;
        }

        imagedestroy($src);
        imagedestroy($dst);

        if ($saved) {
            @chmod($destPath, 0644);
        }
        return $saved;
    }

    /**
     * Delete a file from uploads dir (only if path is inside our uploads folder)
     */
    public static function deleteFile($relativePath) {
        // Only allow paths starting with assets/uploads/
        if (strpos($relativePath, 'assets/uploads/') !== 0) return false;
        $filename = basename($relativePath);
        $fullPath = UPLOAD_DIR . $filename;
        if (file_exists($fullPath) && is_file($fullPath)) {
            return @unlink($fullPath);
        }
        return false;
    }
}
