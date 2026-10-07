<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'semester',
        'faculty',
        'avatar',
        'bio',
        'status_message',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'semester' => 'integer',
        ];
    }

    /**
     * Check if user is a Junior.
     */
    public function isJunior(): bool
    {
        return $this->role === 'junior';
    }

    /**
     * Check if user is a Senior.
     */
    public function isSenior(): bool
    {
        return $this->role === 'senior';
    }

    /**
     * Check if user is Alumni.
     */
    public function isAlumni(): bool
    {
        return $this->role === 'alumni';
    }

    /**
     * Determine if user can upload learning content (Senior or Alumni).
     */
    public function canUpload(): bool
    {
        return in_array($this->role, ['senior', 'alumni', 'admin'], true);
    }

    /**
     * Determine if user can delete the given material.
     */
    public function canDeleteMaterial(LearningMaterial $material): bool
    {
        if ($this->role === 'admin') {
            return true;
        }

        return $this->canUpload() && $material->user_id === $this->id;
    }

    /**
     * Determine if user can rate or review materials (Junior or Senior).
     */
    public function canRateOrReview(): bool
    {
        return in_array($this->role, ['junior', 'senior', 'admin'], true);
    }

    /**
     * Uploaded materials.
     */
    public function materials(): HasMany
    {
        return $this->hasMany(LearningMaterial::class);
    }

    /**
     * Downloads history.
     */
    public function downloads(): HasMany
    {
        return $this->hasMany(MaterialDownload::class);
    }

    /**
     * Downloaded learning materials.
     */
    public function downloadedMaterials(): BelongsToMany
    {
        return $this->belongsToMany(LearningMaterial::class, 'material_downloads', 'user_id', 'material_id')
            ->withTimestamps();
    }

    /**
     * User's ratings.
     */
    public function ratings(): HasMany
    {
        return $this->hasMany(MaterialRating::class);
    }

    /**
     * User's reviews.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(MaterialReview::class);
    }

    /**
     * Notifications.
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class)->latest();
    }

    /**
     * Avatar URL helper.
     */
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar && file_exists(public_path('storage/'.$this->avatar))) {
            return asset('storage/'.$this->avatar);
        }

        // Return a clean stylish SVG avatar based on username initials
        $initial = strtoupper(substr($this->username ?? $this->name, 0, 1));

        return 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&background=ea5d06&color=ffffff&bold=true';
    }
}
