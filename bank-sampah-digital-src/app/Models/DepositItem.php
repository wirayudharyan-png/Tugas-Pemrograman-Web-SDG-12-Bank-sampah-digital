<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DepositItem extends Model
{
    protected $fillable = [
        'deposit_id', 'waste_category_id', 'weight_grams', 'points_per_kg',
        'price_per_kg', 'multiplier_percent', 'points', 'subtotal_value',
    ];

    public function deposit(): BelongsTo
    {
        return $this->belongsTo(Deposit::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(WasteCategory::class, 'waste_category_id');
    }
}
