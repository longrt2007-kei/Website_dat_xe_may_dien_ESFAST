<?php
declare(strict_types=1);

namespace App\Helpers;

class UploadHelper {
    private const ALLOWED_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];
    private const MAX_BYTES = 3145728; // 3MB

    /**
     * Safely validate and store an uploaded image file inside images/<subdir>/.
     * Returns relative URL path (e.g. "images/products/xxx.png") or null on failure/no file.
     */
    public static function uploadImage(array $file, string $subdir = 'products', ?string &$error = null): ?string {
        if (empty($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            $error = 'Tải ảnh lên thất bại (mã lỗi ' . (int)$file['error'] . ').';
            return null;
        }
        if (($file['size'] ?? 0) <= 0 || ($file['size'] ?? 0) > self::MAX_BYTES) {
            $error = 'Kích thước ảnh phải nhỏ hơn 3MB.';
            return null;
        }

        $tmpName = (string)($file['tmp_name'] ?? '');
        if ($tmpName === '' || !is_uploaded_file($tmpName)) {
            $error = 'Tệp tải lên không hợp lệ.';
            return null;
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = (string)$finfo->file($tmpName);
        if (!isset(self::ALLOWED_MIMES[$mime])) {
            $error = 'Chỉ cho phép tải ảnh JPG, PNG, WEBP hoặc GIF.';
            return null;
        }

        $origExt = strtolower(pathinfo((string)($file['name'] ?? ''), PATHINFO_EXTENSION));
        if (in_array($origExt, ['php', 'phtml', 'phar', 'js', 'html', 'htm', 'exe'], true)) {
            $error = 'Định dạng tệp bị cấm.';
            return null;
        }

        $ext = self::ALLOWED_MIMES[$mime];
        $safeSubdir = preg_replace('/[^a-z0-9_\-]/i', '', $subdir) ?: 'uploads';
        $targetDir = ROOT_PATH . '/images/' . $safeSubdir;
        if (!is_dir($targetDir) && !@mkdir($targetDir, 0755, true)) {
            $error = 'Không thể tạo thư mục lưu ảnh.';
            return null;
        }

        $filename = $safeSubdir . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $targetFile = $targetDir . '/' . $filename;
        if (!move_uploaded_file($tmpName, $targetFile)) {
            $error = 'Không thể lưu tệp ảnh lên máy chủ.';
            return null;
        }

        return BASE_URL . '/images/' . $safeSubdir . '/' . $filename;
    }
}
