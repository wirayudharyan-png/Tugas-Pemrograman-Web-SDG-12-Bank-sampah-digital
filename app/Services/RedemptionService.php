<?php

namespace App\Services;

use App\Enums\RedemptionStatus;
use App\Models\Redemption;
use App\Models\RewardItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RedemptionService
{
    public function __construct(private readonly PointService $points)
    {
    }

    /**
     * Nasabah menukar poin dengan sembako. Poin langsung dipotong dan stok dikunci;
     * barang diserahkan petugas kemudian (status pending -> completed).
     */
    public function request(User $user, RewardItem $item, int $quantity): Redemption
    {
        return DB::transaction(function () use ($user, $item, $quantity) {
            $item = RewardItem::query()->lockForUpdate()->findOrFail($item->getKey());

            if (! $item->is_active) {
                throw ValidationException::withMessages(['general' => 'Barang ini sedang tidak tersedia.']);
            }

            if ($item->stock < $quantity) {
                throw ValidationException::withMessages([
                    'general' => "Stok {$item->name} tidak cukup. Sisa stok: {$item->stock} {$item->unit}.",
                ]);
            }

            $cost = $item->points_cost * $quantity;

            $redemption = Redemption::create([
                'code' => 'TMP-'.Str::uuid(),
                'user_id' => $user->id,
                'reward_item_id' => $item->id,
                'quantity' => $quantity,
                'points_spent' => $cost,
                'status' => RedemptionStatus::Pending,
            ]);

            $redemption->update(['code' => sprintf('TKR-%s-%05d', now()->format('Ymd'), $redemption->id)]);

            // Melempar ValidationException bila saldo kurang -> seluruh transaksi di-rollback.
            $this->points->debit($user, $cost, 'redeem', "Penukaran {$redemption->code}: {$item->name} x{$quantity}", $redemption);

            $item->decrement('stock', $quantity);

            return $redemption->load('rewardItem');
        });
    }

    public function complete(Redemption $redemption, User $officer): Redemption
    {
        return DB::transaction(function () use ($redemption, $officer) {
            $redemption = Redemption::query()->lockForUpdate()->findOrFail($redemption->getKey());

            if (! $redemption->isPending()) {
                throw ValidationException::withMessages(['general' => 'Penukaran ini sudah diproses.']);
            }

            $redemption->update([
                'status' => RedemptionStatus::Completed,
                'handled_by' => $officer->id,
                'handled_at' => now(),
            ]);

            return $redemption;
        });
    }

    /** Pembatalan: poin dikembalikan dan stok dipulihkan. */
    public function cancel(Redemption $redemption, User $by, ?string $reason = null): Redemption
    {
        return DB::transaction(function () use ($redemption, $by, $reason) {
            $redemption = Redemption::query()->lockForUpdate()->findOrFail($redemption->getKey());

            if (! $redemption->isPending()) {
                throw ValidationException::withMessages(['general' => 'Penukaran ini sudah diproses dan tidak bisa dibatalkan.']);
            }

            $user = User::query()->findOrFail($redemption->user_id);

            $this->points->credit($user, $redemption->points_spent, 'refund', "Pembatalan penukaran {$redemption->code}", $redemption);

            RewardItem::query()->whereKey($redemption->reward_item_id)->increment('stock', $redemption->quantity);

            $redemption->update([
                'status' => RedemptionStatus::Cancelled,
                'handled_by' => $by->id,
                'handled_at' => now(),
                'cancel_reason' => $reason,
            ]);

            return $redemption;
        });
    }
}
