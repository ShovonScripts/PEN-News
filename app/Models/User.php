<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Auth\MustVerifyEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail as MustVerifyEmailContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmailContract
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, MustVerifyEmail, Notifiable;

    protected $fillable = [
        'name', 'email', 'phone', 'google_id',
        'district_id', 'upazila', 'school_name', 'designation',
        'country', 'birthday', 'gender',
        'avatar', 'password',
        'is_admin', 'is_editor', 'is_active',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_editor' => 'boolean',
            'is_active' => 'boolean',
            'birthday' => 'date',
        ];
    }

    public function getAvatarUrlAttribute(): ?string
    {
        if (! $this->avatar) {
            return null;
        }
        if (preg_match('#^(https?://|data:|//)#i', $this->avatar)) {
            return $this->avatar;
        }
        if (str_starts_with($this->avatar, 'storage/')) {
            return asset($this->avatar);
        }

        return \Illuminate\Support\Facades\Storage::disk('public')->url($this->avatar);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class, 'author_id');
    }

    public function savedArticles(): HasMany
    {
        return $this->hasMany(SavedArticle::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function likedArticles(): BelongsToMany
    {
        return $this->belongsToMany(Article::class, 'article_likes')
            ->withTimestamps();
    }
}
