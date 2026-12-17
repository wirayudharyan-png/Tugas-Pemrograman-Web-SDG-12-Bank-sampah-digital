<?php

namespace App\Services;

use App\Models\PointLedger;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Satu-satunya pintu untuk mengubah saldo poin.
 * Setiap perubahan: kunci baris user -> ubah saldo -> catat di point_ledgers,
 * semuanya dalam satu transaksi database.
 */
class PointService
{
    public function credit(User $user, int $points, string $type, string $description, Model $reference): PointLedger
    {
        return $this->apply($user, abs($points), $type, $description, $reference);
    }

    public function debit(User $user, int $points, string $type, string $description, Model $reference): PointLedger
    {
        return $this->apply($user, -abs($points), $type, $description, $reference);
    }

    private function apply(User $user, int $delta, string $type, string $description, Model $reference): PointLedger
    {
        return DB::transaction(function () use ($user, $delta, $type, $description, $reference) {
            // lockForUpdate mencegah dua transaksi bersamaan membuat saldo salah.
            $locked = User::query()->lockForUpdate()->findOrFail($user->getKey());

            $newBalance = $locked->points_balance + $delta;

            if ($newBalance < 0) {
                throw ValidationException::withMessages([
                    'general' => 'Saldo poin tidak cukup. Saldo saat ini '.fmt_poin($locked->points_balance).' poin.',
                ]);
            }

            $locked->forceFill(['points_balance' => $newBalance])->save();

            // Sinkronkan instance yang dipegang pemanggil.
            $user->forceFill(['points_balance' => $newBalance])->syncOriginalAttribute('points_balance');

            return PointLedger::create([
                'user_id' => $user->getKey(),
                'type' => $type,
                'points' => $delta,
                'balance_after' => $newBalance,
                'description' => $description,
                'reference_type' => $reference->getMorphClass(),
                'reference_id' => $reference->getKey(),
            ]);
        });
    }
}
