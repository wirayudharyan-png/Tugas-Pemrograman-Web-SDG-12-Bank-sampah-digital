<?php

namespace App\Models;

use App\Enums\DepositStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Deposit extends Model
{
    protected $fillable = [
        'code', 'user_id', 'officer_id', 'total_weight_grams', 'total_points', 'total_value',
        'status', 'note', 'deposited_at', 'voided_at', 'voided_by', 'void_reason',
    ];

    protected function casts(): array
    {
        return [
            'status' => DepositStatus::class,
            'deposited_at' => 'datetime',
            'voided_at' => 'datetime',
            'total_weight_grams' => 'integer',
            'total_points' => 'integer',
            'total_value' => 'integer',
        ];
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('status', DepositStatus::Completed->value);
    }

    public function nasabah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function officer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'officer_id');
    }

    public function voidedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'voided_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(DepositItem::class);
    }

    public function isVoid(): bool
    {
        return $this->status === DepositStatus::Void;
    }
}
