<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

class Staff extends Model
{
    protected $table = 'staff';

    protected $fillable = [
        'name_bn', 'name_en', 'designation_bn', 'designation_en',
        'staff_type', 'bio_bn', 'bio_en', 'photo', 'email', 'phone', 'location',
        'order', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function articles(): BelongsToMany
    {
        return $this->belongsToMany(Article::class, 'article_staff');
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (! $this->photo) {
            return null;
        }
        if (preg_match('#^(https?://|data:|//)#i', $this->photo)) {
            return $this->photo;
        }
        if (str_starts_with($this->photo, 'storage/')) {
            return asset($this->photo);
        }

        return Storage::disk('public')->url($this->photo);
    }
}
