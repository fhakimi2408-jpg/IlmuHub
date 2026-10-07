<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'material_id',
        'comment',
        'helpful_votes',
    ];

    protected function casts(): array
    {
        return [
            'helpful_votes' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(LearningMaterial::class, 'material_id');
    }
}
