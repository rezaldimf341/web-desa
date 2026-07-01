<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    protected $table = 'files';

    protected $fillable = [
        'original_name',
        'file_path',
        'extension',
        'size',
        'category',
        'description',
    ];

    /**
     * Get formatted file size
     */
    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->size;
        
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }

    /**
     * Get file icon based on extension
     */
    public function getFileIconAttribute(): string
    {
        $icons = [
            'pdf'  => 'fa-file-pdf text-danger',
            'doc'  => 'fa-file-word text-primary',
            'docx' => 'fa-file-word text-primary',
            'xls'  => 'fa-file-excel text-success',
            'xlsx' => 'fa-file-excel text-success',
            'ppt'  => 'fa-file-powerpoint text-warning',
            'pptx' => 'fa-file-powerpoint text-warning',
            'jpg'  => 'fa-file-image text-info',
            'jpeg' => 'fa-file-image text-info',
            'png'  => 'fa-file-image text-info',
            'gif'  => 'fa-file-image text-info',
            'zip'  => 'fa-file-archive text-secondary',
            'rar'  => 'fa-file-archive text-secondary',
        ];

        return $icons[strtolower($this->extension)] ?? 'fa-file text-muted';
    }
}