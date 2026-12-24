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
        'matric_no',
        'email',
        'password',
        'role',
        'theme',
        'semester',
        'faculty',
        'avatar',
        'bio',
        'status_message',
    ];

    /**
     * Official Faculty Name for IlmuHub.
     */
    public const FACULTY_NAME = 'Faculty of Computing and Meta-Technology (META)';

    /**
     * Official programs under META (Fakulti Komputeran dan Meta-Teknologi) UPSI.
     */
    public const META_PROGRAMS = [
        'SOFTWARE ENGINEERING (AC10)' => 'Software Engineering (AC10)',
        'INFORMATION TECHNOLOGY (AT20)' => 'Information Technology (AT20)',
        'MULTIMEDIA (AT46)' => 'Multimedia (AT46)',
    ];

    /**
     * Check if a given faculty string is valid for META UPSI.
     */
    public static function isMetaFaculty(?string $faculty): bool
    {
        if (blank($faculty)) {
            return false;
        }

        $keywords = ['meta', 'ac10', 'at20', 'at46', 'software engineering', 'information technology', 'multimedia', 'computing', 'komputer', 'perisian'];
        foreach ($keywords as $keyword) {
            if (stripos($faculty, $keyword) !== false) {
                return true;
            }
        }

        return in_array($faculty, array_keys(self::META_PROGRAMS), true)
            || in_array($faculty, array_values(self::META_PROGRAMS), true);
    }

    /**
     * Determine user role from matric number, email, or semester.
     * Rule:
     * - Alumni: Matric year <= 2022 (e.g. D2022, D2021...) or @alumni.upsi.edu.my
     * - Senior: Matric year 2023 or 2024 (e.g. D2024, D2023) or semester >= 5
     * - Junior: Matric year >= 2025 (e.g. D2025, D2026...) or semester < 5
     */
    public static function determineRole(?string $matricNo = null, ?string $email = null, ?int $semester = null): string
    {
        if ($email && str_ends_with(strtolower($email), '@alumni.upsi.edu.my')) {
            return 'alumni';
        }

        $targetString = $matricNo ?: ($email ? strstr($email, '@', true) : '');

        if ($targetString && preg_match('/(?:[a-zA-Z]*)(\d{4})/', $targetString, $matches)) {
            $year = (int) $matches[1];

            if ($year >= 2000 && $year <= 2099) {
                if ($year <= 2022) {
                    return 'alumni';
                } elseif ($year >= 2025) {
                    return 'junior';
                } else {
                    return 'senior';
                }
            }
        }

        if ($semester !== null) {
            return ($semester >= 5) ? 'senior' : 'junior';
        }

        return 'junior';
    }

    /**
     * Determine estimated semester automatically from matric number or email.
     * Rule:
     * - Alumni (year <= 2022 or @alumni): null
     * - D2023: Semester 6
     * - D2024: Semester 5 (Senior)
     * - D2025: Semester 2 (Junior)
     * - D2026+: Semester 1 (Junior)
     */
    public static function determineSemester(?string $matricNo = null, ?string $email = null): ?int
    {
        if ($email && str_ends_with(strtolower($email), '@alumni.upsi.edu.my')) {
            return null;
        }

        $targetString = $matricNo ?: ($email ? strstr($email, '@', true) : '');

        if ($targetString && preg_match('/(?:[a-zA-Z]*)(\d{4})/', $targetString, $matches)) {
            $year = (int) $matches[1];

            if ($year >= 2000 && $year <= 2099) {
                if ($year <= 2022) {
                    return null; // Alumni
                } elseif ($year === 2023) {
                    return 6;
                } elseif ($year === 2024) {
                    return 5;
                } elseif ($year === 2025) {
                    return 2;
                } else {
                    return 1;
                }
            }
        }

        return 1;
    }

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
