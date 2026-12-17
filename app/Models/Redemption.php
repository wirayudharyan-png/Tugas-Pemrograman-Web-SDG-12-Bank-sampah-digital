<?php

namespace App\Models;

use App\Enums\RedemptionStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Redemption extends Model
{
    protected $fillable = [
        'code', 'user_id', 'reward_item_id', 'quantity', 'points_spent',
        'status', 'handled_by', 'handled_at', 'cancel_reason',
    ];

    protected function casts(): array
    {
        return [
            'status' => RedemptionStatus::class,
            'handled_at' => 'datetime',
            'quantity' => 'integer',
            'points_spent' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function rewardItem(): BelongsTo
    {
        return $this->belongsTo(RewardItem::class);
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function isPending(): bool
    {
        return $this->status === RedemptionStatus::Pending;
    }
}
