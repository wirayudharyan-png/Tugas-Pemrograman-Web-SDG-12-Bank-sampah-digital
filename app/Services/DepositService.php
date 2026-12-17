<?php

namespace App\Services;

use App\Enums\DepositStatus;
use App\Models\Deposit;
use App\Models\User;
use App\Models\WasteCategory;
use BankSampah\Poin\PoinCalculator;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class DepositService
{
    public function __construct(
        private readonly PoinCalculator $calculator,
        private readonly PointService $points,
    ) {
    }

    /**
     * Mencatat setoran sampah + menambah poin nasabah (atomik).
     *
     * @param  array<int, array{waste_category_id: int|string, weight_kg: int|float|string}>  $items
     */
    public function record(User $nasabah, User $officer, array $items, ?string $note = null, ?CarbonInterface $at = null): Deposit
    {
        return DB::transaction(function () use ($nasabah, $officer, $items, $note, $at) {
            $nasabah = User::query()->lockForUpdate()->findOrFail($nasabah->getKey());

            // Level dihitung dari total berat SEBELUM setoran ini.
            $tier = $this->calculator->tierFor($nasabah->lifetime_weight_grams);

            $categories = WasteCategory::query()->active()
                ->whereIn('id', array_column($items, 'waste_category_id'))
                ->get()->keyBy('id');

            $deposit = Deposit::create([
                'code' => 'TMP-'.Str::uuid(),
                'user_id' => $nasabah->id,
                'officer_id' => $officer->id,
                'status' => DepositStatus::Completed,
                'note' => $note,
                'deposited_at' => $at ?? now(),
            ]);

            $totalGrams = $totalPoints = $totalValue = 0;

            foreach ($items as $row) {
                $category = $categories->get((int) $row['waste_category_id']);

                if (! $category) {
                    throw ValidationException::withMessages([
                        'general' => 'Kategori sampah tidak ditemukan atau sudah dinonaktifkan.',
                    ]);
                }

                $grams = (int) round(((float) $row['weight_kg']) * 1000);
                $points = $this->calculator->calculate($grams, $category->points_per_kg, $tier);
                $value = (int) round($grams * $category->price_per_kg / 1000);

                $deposit->items()->create([
                    'waste_category_id' => $category->id,
                    'weight_grams' => $grams,
                    'points_per_kg' => $category->points_per_kg,
                    'price_per_kg' => $category->price_per_kg,
                    'multiplier_percent' => $tier->multiplierPercent,
                    'points' => $points,
                    'subtotal_value' => $value,
                ]);

                $totalGrams += $grams;
                $totalPoints += $points;
                $totalValue += $value;
            }

            // Kode final dibuat dari ID agar unik tanpa risiko balapan (race condition).
            $deposit->update([
                'code' => sprintf('STR-%s-%05d', $deposit->deposited_at->format('Ymd'), $deposit->id),
                'total_weight_grams' => $totalGrams,
                'total_points' => $totalPoints,
                'total_value' => $totalValue,
            ]);

            $nasabah->increment('lifetime_weight_grams', $totalGrams);

            $this->points->credit($nasabah, $totalPoints, 'earn', "Setoran {$deposit->code}", $deposit);

            return $deposit->load(['items.category', 'nasabah', 'officer']);
        });
    }

    /**
     * Membatalkan setoran (hanya admin). Poin ditarik kembali; gagal bila poin sudah terpakai.
     */
    public function void(Deposit $deposit, User $admin, string $reason): Deposit
    {
        return DB::transaction(function () use ($deposit, $admin, $reason) {
            $deposit = Deposit::query()->lockForUpdate()->findOrFail($deposit->getKey());

            if ($deposit->status !== DepositStatus::Completed) {
                throw ValidationException::withMessages(['general' => 'Setoran ini sudah dibatalkan sebelumnya.']);
            }

            $nasabah = User::query()->lockForUpdate()->findOrFail($deposit->user_id);

            if ($nasabah->points_balance < $deposit->total_points) {
                throw ValidationException::withMessages([
                    'general' => 'Poin dari setoran ini sudah dipakai nasabah, sehingga setoran tidak dapat dibatalkan.',
                ]);
            }

            $this->points->debit($nasabah, $deposit->total_points, 'reversal', "Pembatalan setoran {$deposit->code}", $deposit);

            $nasabah->forceFill([
                'lifetime_weight_grams' => max(0, $nasabah->lifetime_weight_grams - $deposit->total_weight_grams),
            ])->save();

            $deposit->update([
                'status' => DepositStatus::Void,
                'voided_at' => now(),
                'voided_by' => $admin->id,
                'void_reason' => $reason,
            ]);

            return $deposit;
        });
    }
}
