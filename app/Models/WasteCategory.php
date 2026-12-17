<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class WasteCategory extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'points_per_kg', 'price_per_kg', 'is_active'];

    protected function casts(): array
    {
        return [
            'points_per_kg' => 'integer',
            'price_per_kg' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $category) {
            if (blank($category->slug) || $category->isDirty('name')) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function depositItems(): HasMany
    {
        return $this->hasMany(DepositItem::class);
    }
}
