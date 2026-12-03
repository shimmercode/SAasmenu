<?php
namespace App\Services;

use App\Models\MediaFile;

class MediaService {
    
    private string $uploadPath;
    private int $maxSize;
    private array $allowedTypes;
    
    public function __construct() {
        $this->uploadPath = BASE_PATH . '/public/uploads';
        $this->maxSize = 5 * 1024 * 1024;
        $this->allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
        ];
    }
    
    public function upload(array $file, int $tenantId, int $userId = null): array {
        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return ['success' => false, 'message' => 'Invalid file'];
        }
        
        if ($file['size'] > $this->maxSize) {
            return ['success' => false, 'message' => 'File too large (max 5MB)'];
        }
        
        $mimeType = mime_content_type($file['tmp_name']);
        if (!isset($this->allowedTypes[$mimeType])) {
            return ['success' => false, 'message' => 'Invalid file type'];
        }
        
        $ext = $this->allowedTypes[$mimeType];
        $filename = uniqid('media_', true) . '.' . $ext;
        $subdir = 'tenant_' . $tenantId;
        $fullDir = $this->uploadPath . '/' . $subdir;
        
        if (!is_dir($fullDir)) {
            mkdir($fullDir, 0755, true);
        }
        
        $destination = $fullDir . '/' . $filename;
        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            return ['success' => false, 'message' => 'Upload failed'];
        }
        
        $media = MediaFile::create([
            'tenant_id' => $tenantId,
            'user_id' => $userId,
            'filename' => $filename,
            'original_filename' => $file['name'],
            'mime_type' => $mimeType,
            'size' => $file['size'],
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
    
    public function delete(int $mediaId, int $tenantId): array {
        $media = MediaFile::find($mediaId);
        if (!$media || $media->tenant_id !== $tenantId) {
            return ['success' => false, 'message' => 'Not found'];
        }
        
        $path = BASE_PATH . '/public' . $media->path;
        if (file_exists($path)) {
            unlink($path);
        }
        
        $media->delete();
        
        return ['success' => true, 'message' => 'Deleted'];
    }
    
    public function getForTenant(int $tenantId, int $limit = 50): array {
        $sql = "SELECT * FROM media_files WHERE tenant_id = ? ORDER BY created_at DESC LIMIT ?";
        $results = \App::getInstance()->make('db')->fetchAll($sql, [$tenantId, $limit]);
        
        return array_map(function($row) {
            return new MediaFile((array)$row);
        }, $results);
    }
    
    public function getStorageUsed(int $tenantId): int {
        $sql = "SELECT COALESCE(SUM(size), 0) as total FROM media_files WHERE tenant_id = ?";
        $result = \App::getInstance()->make('db')->fetch($sql, [$tenantId]);
        return (int)($result->total ?? 0);
    }
}
