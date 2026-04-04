<?php

namespace App\Models;

use App\Models\Folder;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class File extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'path', 'mime_type', 'size', 'user_id', 'folder_id'];

    // Relasi ke User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Folder
    public function folder(): BelongsTo
    {
        return $this->belongsTo(Folder::class);
    }

    // Helper: Mendapatkan URL file yang bisa diakses
    public function getUrlAttribute()
    {
        return Storage::url($this->path);
    }
    
    // Helper: Format ukuran file agar mudah dibaca (KB, MB, GB)
    public function getReadableSizeAttribute()
    {
        $bytes = $this->size;
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        for ($i = 0; $bytes > 1024; $i++) $bytes /= 1024;
        return round($bytes, 2) . ' ' . $units[$i];
    }
}
