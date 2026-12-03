<?php
namespace App\Models;

use App\Core\Model;

class QrCode extends Model {
    protected string $table = 'qr_codes';
    protected array $fillable = [
        'tenant_id', 'content', 'format', 'size', 'error_correction',
        'foreground_color', 'background_color', 'logo_path', 'file_path', 'is_active',
    ];
}
