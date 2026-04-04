<?php

namespace App\Models;

use App\Models\Folder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Folder extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'user_id', 'parent_id'];

    // Relasi ke User (Pemilik)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Folder Induk (Parent)
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Folder::class, 'parent_id');
    }

    // Relasi ke Sub-Folder (Children)
    public function children(): HasMany
    {
        return $this->hasMany(Folder::class, 'parent_id');
    }

    // Relasi ke File yang ada di dalam folder ini
    public function files(): HasMany
    {
        return $this->hasMany(File::class);
    }
    // app/Models/Folder.php
    public function getBreadcrumbs()
    {
        $breadcrumbs = collect();
        $folder = $this;

        while ($folder) {
            $breadcrumbs->prepend($folder);
            $folder = $folder->parent;
        }

        return $breadcrumbs;
    }
}
