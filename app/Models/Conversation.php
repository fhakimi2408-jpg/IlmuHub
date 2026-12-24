<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_one_id',
        'user_two_id',
        'last_message_at',
    ];

    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
        ];
    }

    public function userOne(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_one_id');
    }

    public function userTwo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_two_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ChatMessage::class);
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(ChatMessage::class)->latestOfMany();
    }

    /**
     * Get the peer user for the current user.
     */
    public function getOtherUser(User $currentUser): ?User
    {
        return $this->user_one_id === $currentUser->id ? $this->userTwo : $this->userOne;
    }

    /**
     * Count unread messages for a specific user.
     */
    public function unreadCountFor(int $userId): int
    {
        return $this->messages()
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->count();
    }

    /**
     * Find or create conversation between two users.
     */
    public static function findOrCreateBetween(int $userA, int $userB): self
    {
        $first = min($userA, $userB);
        $second = max($userA, $userB);

        return self::firstOrCreate(
            ['user_one_id' => $first, 'user_two_id' => $second],
            ['last_message_at' => now()]
        );
    }
}
