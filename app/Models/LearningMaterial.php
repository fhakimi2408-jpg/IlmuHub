<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LearningMaterial extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'topic',
        'course_code',
        'semester',
        'faculty',
        'description',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
        'cover_image',
        'downloads_count',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'downloads_count' => 'integer',
            'views_count' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function downloads(): HasMany
    {
        return $this->hasMany(MaterialDownload::class, 'material_id');
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(MaterialRating::class, 'material_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(MaterialReview::class, 'material_id')->latest();
    }

    /**
     * Compute average rating.
     */
    public function getAverageRatingAttribute(): float
    {
        $avg = $this->ratings()->avg('rating');

        return $avg ? round((float) $avg, 1) : 0.0;
    }

    /**
     * Total ratings count.
     */
    public function getRatingsCountAttribute(): int
    {
        return $this->ratings()->count();
    }

    /**
     * Rating distribution breakdown for 1 to 5 stars.
     */
    public function getRatingBreakdownAttribute(): array
    {
        $total = $this->ratings_count;
        $breakdown = [];

        for ($i = 5; $i >= 1; $i--) {
            $count = $this->ratings()->where('rating', $i)->count();
            $percentage = $total > 0 ? round(($count / $total) * 100) : 0;
            $breakdown[$i] = [
                'stars' => $i,
                'count' => $count,
                'percentage' => $percentage,
            ];
        }

        return $breakdown;
    }

    /**
     * Human-readable file size.
     */
    public function getFormattedFileSizeAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1).' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1).' KB';
        }

        return $bytes.' B';
    }

    /**
     * Scope for searching materials per FR009 and Pre/Post Search screens.
     */
    public function scopeSearch(Builder $query, array $filters): Builder
    {
        if (! empty($filters['query'])) {
            $term = '%'.trim($filters['query']).'%';
            $query->where(function (Builder $q) use ($term) {
                $q->whereLike('title', $term, caseSensitive: false)
                    ->orWhereLike('course_code', $term, caseSensitive: false)
                    ->orWhereLike('topic', $term, caseSensitive: false)
                    ->orWhereLike('faculty', $term, caseSensitive: false)
                    ->orWhereLike('description', $term, caseSensitive: false);
            });
        }

        if (! empty($filters['title'])) {
            $query->whereLike('title', '%'.trim($filters['title']).'%', caseSensitive: false);
        }

        if (! empty($filters['course_code'])) {
            $query->whereLike('course_code', '%'.trim($filters['course_code']).'%', caseSensitive: false);
        }

        if (! empty($filters['faculty'])) {
            $query->where('faculty', $filters['faculty']);
        }

        if (! empty($filters['semester'])) {
            $query->where('semester', $filters['semester']);
        }

        if (! empty($filters['date_published'])) {
            $query->whereDate('created_at', $filters['date_published']);
        }

        return $query;
    }
}
