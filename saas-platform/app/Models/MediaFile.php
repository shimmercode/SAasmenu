<?php
namespace App\Models;

use App\Core\Model;

class MediaFile extends Model {
    protected string $table = 'media_files';
    protected array $fillable = [
        'tenant_id', 'user_id', 'filename', 'original_filename', 'mime_type',
        'size', 'disk', 'path', 'url', 'alt_text', 'title', 'metadata',
    ];
}
