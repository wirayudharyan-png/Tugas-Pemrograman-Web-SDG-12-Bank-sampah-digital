<?php

namespace App\Models;

use App\Enums\Role;
use BankSampah\Poin\PoinCalculator;
use BankSampah\Poin\Tier;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /** points_balance & lifetime_weight_grams sengaja TIDAK mass-assignable. */
    protected $fillable = ['name', 'email', 'password', 'role', 'phone', 'address'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => Role::class,
            'points_balance' => 'integer',
            'lifetime_weight_grams' => 'integer',
        ];
    }

    public function hasRole(Role|string ...$roles): bool
    {
        foreach ($roles as $role) {
            $value = $role instanceof Role ? $role->value : $role;
            if ($this->role?->value === $value) {
                return true;
            }
        }

        return false;
    }

    public function isStaff(): bool
    {
        return $this->hasRole(Role::Admin, Role::Petugas);
    }

    public function scopeNasabah(Builder $query): Builder
    {
        return $query->where('role', Role::Nasabah->value);
    }

    public function deposits(): HasMany
    {
        return $this->hasMany(Deposit::class);
    }

    public function redemptions(): HasMany
    {
        return $this->hasMany(Redemption::class);
    }

    public function pointLedgers(): HasMany
    {
        return $this->hasMany(PointLedger::class);
    }

    /** Level nasabah saat ini (dihitung oleh paket bank-sampah/poin). */
    public function tier(): Tier
    {
        return app(PoinCalculator::class)->tierFor($this->lifetime_weight_grams);
    }

    public function nextTier(): ?Tier
    {
        return app(PoinCalculator::class)->nextTier($this->lifetime_weight_grams);
    }
}
