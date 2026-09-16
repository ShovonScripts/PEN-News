<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArchiveDocument extends Model
{
    protected $fillable = ['title_bn', 'title_en', 'slug', 'description_bn', 'file_path', 'file_type', 'file_size', 'year', 'subcategory', 'is_published', 'uploaded_by'];

    public function getFileUrlAttribute(): ?string
    {
        if (! $this->file_path) {
            return null;
        }
        if (preg_match('#^(https?://|data:|//)#i', $this->file_path)) {
            return $this->file_path;
        }
        if (str_starts_with($this->file_path, 'storage/')) {
            return asset($this->file_path);
        }

        return asset('storage/' . $this->file_path);
    }
}
