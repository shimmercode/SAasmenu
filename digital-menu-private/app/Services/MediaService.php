<?php
/**
 * Media / Image Upload Service
 * PHP 7.4 compatible · Secure upload pipeline
 */

class MediaService
{
    /** @var PDO */
    private $db;
    /** @var array */
    private $config;
    /** @var string */
    private $uploadDir;

    /** @var array Allowed MIME types */
    private $allowedMimes = array(
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    );

    /** @var int Max file size (5MB) */
    private $maxSize = 5242880;

    /** @var int Max width */
    private $maxWidth = 2400;

    /** @var int Max height */
    private $maxHeight = 2400;

    /**
     * @param PDO $db
     * @param array $config
     */
    public function __construct(PDO $db, array $config)
    {
        $this->db = $db;
        $this->config = $config;
        $this->uploadDir = rtrim($config['storage_path'], '/') . '/uploads';

        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    /**
     * Handle file upload from $_FILES.
     *
     * @param array $file $_FILES entry
     * @param int $storeId Store ID for ownership
     * @return array|false { id, path, url, width, height } or false
     */
    public function upload(array $file, $storeId)
    {
        // Validate no upload errors
        if (!isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        // Validate size
        if ($file['size'] > $this->maxSize) {
            return false;
        }

        // Detect actual MIME type
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
        } else {
            $mime = mime_content_type($file['tmp_name']);
        }

        if (!isset($this->allowedMimes[$mime])) {
            return false;
        }

        // Validate image dimensions
        $imageInfo = @getimagesize($file['tmp_name']);
        if ($imageInfo === false) {
            return false;
        }

        $width = $imageInfo[0];
        $height = $imageInfo[1];

        if ($width > $this->maxWidth || $height > $this->maxHeight) {
            return false;
        }

        // Generate safe filename
        $extension = $this->allowedMimes[$mime];
        $storedName = bin2hex(random_bytes(16)) . '.' . $extension;
        $subDir = $this->uploadDir . '/' . $storeId;

        if (!is_dir($subDir)) {
            mkdir($subDir, 0755, true);
        }

        $destPath = $subDir . '/' . $storedName;

        // SECURITY: Re-encode image through GD to strip any embedded PHP/scripts
        // This prevents polyglot attacks (files that are both valid images and PHP)
        if (function_exists('imagecreatefromstring')) {
            $rawData = file_get_contents($file['tmp_name']);
            $sourceImage = @imagecreatefromstring($rawData);

            if ($sourceImage === false) {
                // Image data is corrupted or invalid
                return false;
            }

            $reEncoded = false;
            switch ($mime) {
                case 'image/jpeg':
                    $reEncoded = imagejpeg($sourceImage, $destPath, 90);
                    break;
                case 'image/png':
                    // PNG is lossless, save with compression
                    imagesavealpha($sourceImage, true);
                    $reEncoded = imagepng($sourceImage, $destPath, 6);
                    break;
                case 'image/webp':
                    if (function_exists('imagewebp')) {
                        $reEncoded = imagewebp($sourceImage, $destPath, 90);
                    } else {
                        // Fallback: save as JPEG if WebP output not available
                        $storedName = pathinfo($storedName, PATHINFO_FILENAME) . '.jpg';
                        $destPath = $subDir . '/' . $storedName;
                        $extension = 'jpg';
                        $reEncoded = imagejpeg($sourceImage, $destPath, 90);
                    }
                    break;
            }

            imagedestroy($sourceImage);

            if (!$reEncoded) {
                return false;
            }
        } else {
            // GD not available — fall back to move_uploaded_file
            // WARNING: without GD re-encoding, polyglot files cannot be detected
            if (!move_uploaded_file($file['tmp_name'], $destPath)) {
                return false;
            }
        }

        // Record in database
        $stmt = $this->db->prepare(
            "INSERT INTO media_files (store_id, original_filename, stored_filename, file_path, mime_type, file_size, width, height)
             VALUES (:store_id, :original, :stored, :path, :mime, :size, :width, :height)"
        );

        $stmt->execute(array(
            ':store_id' => $storeId,
            ':original' => basename($file['name']),
            ':stored' => $storedName,
            ':path' => $destPath,
            ':mime' => $mime,
            ':size' => $file['size'],
            ':width' => $width,
            ':height' => $height,
        ));

        $id = (int) $this->db->lastInsertId();

        return array(
            'id' => $id,
            'path' => $destPath,
            'url' => '/app/assets/uploads/' . $storeId . '/' . $storedName,
            'width' => $width,
            'height' => $height,
        );
    }

    /**
     * Delete a media file.
     *
     * @param int $mediaId
     * @param int $storeId
     * @return bool
     */
    public function delete($mediaId, $storeId)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM media_files WHERE id = :id AND store_id = :store_id LIMIT 1"
        );
        $stmt->execute(array(':id' => $mediaId, ':store_id' => $storeId));
        $media = $stmt->fetch();

        if (!$media) {
            return false;
        }

        if (file_exists($media['file_path'])) {
            @unlink($media['file_path']);
        }

        $stmt = $this->db->prepare("DELETE FROM media_files WHERE id = :id AND store_id = :store_id");
        return $stmt->execute(array(':id' => $mediaId, ':store_id' => $storeId));
    }

    /**
     * Get public URL for a stored file.
     *
     * @param string $storedPath
     * @param string $baseUrl
     * @return string
     */
    public function getPublicUrl($storedPath, $baseUrl)
    {
        // Extract store_id and filename from path
        if (preg_match('/\/(\d+)\/([a-f0-9]+\.\w+)$/', $storedPath, $m)) {
            return $baseUrl . '/uploads/' . $m[1] . '/' . $m[2];
        }
        return '';
    }
}
