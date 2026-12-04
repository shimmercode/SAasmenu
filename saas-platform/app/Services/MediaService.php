<?php
namespace App\Services;

use App\Models\MediaFile;

class MediaService {

    private string $uploadPath;
    private int $maxSize;
    private array $allowedTypes;

    public function __construct() {
        $this->uploadPath = BASE_PATH . '/public/uploads';
        $this->maxSize = (int)config('upload.max_size', 5 * 1024 * 1024);
        $this->allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
        ];
    }

    public function upload(array $file, int $tenantId, ?int $userId = null): array {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'Upload error'];
        }

        if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return ['success' => false, 'message' => 'Invalid uploaded file'];
        }

        $size = (int)($file['size'] ?? filesize($file['tmp_name']));
        if ($size <= 0 || $size > $this->maxSize) {
            return ['success' => false, 'message' => 'File too large (max 5MB)'];
        }

        // Enforce storage quota if tenant has finite storage_mb limit
        $subService = new SubscriptionService();
        $limitMb = $subService->getLimit($tenantId, 'storage_mb');
        if ($limitMb > 0) {
            $used = $this->getStorageUsed($tenantId);
            if (($used + $size) > ($limitMb * 1024 * 1024)) {
                return ['success' => false, 'message' => 'Storage quota exceeded'];
            }
        }

        $mimeType = $this->detectRealImageMime($file['tmp_name']);
        if ($mimeType === null || !isset($this->allowedTypes[$mimeType])) {
            return ['success' => false, 'message' => 'Invalid or unsupported image file'];
        }

        $ext = $this->allowedTypes[$mimeType];
        $filename = 'media_' . bin2hex(random_bytes(12)) . '.' . $ext;
        $subdir = 'tenant_' . $tenantId;
        $fullDir = $this->uploadPath . '/' . $subdir;

        if (!is_dir($fullDir)) {
            mkdir($fullDir, 0755, true);
        }

        $destination = $fullDir . '/' . $filename;
        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            return ['success' => false, 'message' => 'Upload failed'];
        }

        $originalName = basename((string)($file['name'] ?? $filename));
        $originalName = preg_replace('/[\x00-\x1F\x7F]/u', '', $originalName);

        $media = MediaFile::create([
            'tenant_id' => $tenantId,
            'user_id' => $userId,
            'filename' => $filename,
            'original_filename' => $originalName ?: $filename,
            'mime_type' => $mimeType,
            'size' => $size,
            'disk' => 'local',
            'path' => "/uploads/{$subdir}/{$filename}",
            'url' => "/uploads/{$subdir}/{$filename}",
        ]);

        return [
            'success' => true,
            'media' => $media->toArray(),
            'url' => $media->url,
        ];
    }

    public function detectRealImageMime(string $tmpPath): ?string {
        if (!is_file($tmpPath)) {
            return null;
        }
        $mimeType = null;
        if (function_exists('finfo_open')) {
            $finfo = @finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo) {
                $mimeType = @finfo_file($finfo, $tmpPath) ?: null;
                @finfo_close($finfo);
            }
        } elseif (function_exists('mime_content_type')) {
            $mimeType = @mime_content_type($tmpPath) ?: null;
        }

        if ($mimeType === null || !isset($this->allowedTypes[$mimeType])) {
            return null;
        }

        $imageInfo = @getimagesize($tmpPath);
        if (!is_array($imageInfo) || empty($imageInfo['mime'])) {
            return null;
        }

        if ($imageInfo['mime'] !== $mimeType) {
            return null;
        }

        return $mimeType;
    }

    public function delete(int $mediaId, int $tenantId): array {
        $media = MediaFile::find($mediaId);
        if (!$media || (int)$media->tenant_id !== $tenantId) {
            return ['success' => false, 'message' => 'Not found'];
        }

        $baseUploads = realpath($this->uploadPath);
        $candidate = BASE_PATH . '/public' . $media->path;
        $realFile = realpath($candidate);

        if ($baseUploads !== false && $realFile !== false && str_starts_with($realFile, $baseUploads . DIRECTORY_SEPARATOR) && is_file($realFile)) {
            unlink($realFile);
        }

        $media->delete();

        return ['success' => true, 'message' => 'Deleted'];
    }

    public function getForTenant(int $tenantId, int $limit = 50): array {
        $limit = max(1, min(200, $limit));
        $sql = "SELECT * FROM media_files WHERE tenant_id = :tid ORDER BY created_at DESC LIMIT :lim";
        $results = \App::getInstance()->make('db')->fetchAll($sql, ['tid' => $tenantId, 'lim' => $limit]);

        return array_map(function ($row) {
            return new MediaFile((array)$row);
        }, $results);
    }

    public function getStorageUsed(int $tenantId): int {
        $sql = "SELECT COALESCE(SUM(size), 0) as total FROM media_files WHERE tenant_id = :tid";
        $result = \App::getInstance()->make('db')->fetch($sql, ['tid' => $tenantId]);
        return (int)($result->total ?? 0);
    }
}
