<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $fillable = [
        'name', 'file_name', 'path', 'mime_type', 'size',
        'folder', 'alt_text', 'credit', 'uploaded_by',
    ];

    protected $casts = [
        'size' => 'integer',
    ];

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function scopeImages($query)
    {
        return $query->where('mime_type', 'like', 'image/%');
    }

    public function getUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->path);
    }

    public function getThumbnailAttribute(): string
    {
        if (str_starts_with((string) $this->mime_type, 'image/')) {
            return $this->url;
        }

        return asset('vendor/file-placeholder.svg');
    }

    public function getIsImageAttribute(): bool
    {
        return str_starts_with((string) $this->mime_type, 'image/');
    }

    public function getHumanSizeAttribute(): string
    {
        if (! $this->size) {
            return '—';
        }
        $kb = $this->size / 1024;
        if ($kb < 1024) {
            return round($kb, 1).' KB';
        }

        return round($kb / 1024, 1).' MB';
    }

    protected static function booted(): void
    {
        static::deleting(function (Media $media) {
            Storage::disk('public')->delete($media->path);
        });
    }
}
