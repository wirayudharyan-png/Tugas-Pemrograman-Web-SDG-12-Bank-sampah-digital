<?php

namespace App\Services;

use App\Models\Deposit;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Query agregasi untuk dashboard admin dan halaman laporan.
 * Hanya setoran berstatus "completed" yang dihitung.
 */
class ReportService
{
    public function byCategory(?CarbonInterface $from = null, ?CarbonInterface $to = null): Collection
    {
        return DB::table('deposit_items')
            ->join('deposits', 'deposits.id', '=', 'deposit_items.deposit_id')
            ->join('waste_categories', 'waste_categories.id', '=', 'deposit_items.waste_category_id')
            ->where('deposits.status', 'completed')
            ->when($from, fn ($q) => $q->where('deposits.deposited_at', '>=', $from))
            ->when($to, fn ($q) => $q->where('deposits.deposited_at', '<=', $to))
            ->groupBy('waste_categories.id', 'waste_categories.name')
            ->select(
                'waste_categories.name',
                DB::raw('SUM(deposit_items.weight_grams) as grams'),
                DB::raw('SUM(deposit_items.points) as points'),
                DB::raw('SUM(deposit_items.subtotal_value) as value'),
            )
            ->orderByDesc('grams')
            ->get();
    }

    public function topNasabah(?CarbonInterface $from = null, ?CarbonInterface $to = null, int $limit = 10): Collection
    {
        return DB::table('deposits')
            ->join('users', 'users.id', '=', 'deposits.user_id')
            ->where('deposits.status', 'completed')
            ->when($from, fn ($q) => $q->where('deposits.deposited_at', '>=', $from))
            ->when($to, fn ($q) => $q->where('deposits.deposited_at', '<=', $to))
            ->groupBy('users.id', 'users.name')
            ->select(
                'users.name',
                DB::raw('COUNT(deposits.id) as trips'),
                DB::raw('SUM(deposits.total_weight_grams) as grams'),
                DB::raw('SUM(deposits.total_points) as points'),
            )
            ->orderByDesc('grams')
            ->limit($limit)
            ->get();
    }

    /** Total berat per bulan untuk N bulan terakhir: ['2026-07' => gram, ...] */
    public function monthlyWeight(int $months = 6): Collection
    {
        $start = now()->subMonths($months - 1)->startOfMonth();

        $grouped = Deposit::query()->completed()
            ->where('deposited_at', '>=', $start)
            ->get(['deposited_at', 'total_weight_grams'])
            ->groupBy(fn ($d) => $d->deposited_at->format('Y-m'))
            ->map(fn ($rows) => (int) $rows->sum('total_weight_grams'));

        return collect(range(0, $months - 1))->mapWithKeys(function ($i) use ($start, $grouped) {
            $month = $start->copy()->addMonths($i);

            return [$month->format('Y-m') => [
                'label' => $month->translatedFormat('M Y'),
                'grams' => $grouped->get($month->format('Y-m'), 0),
            ]];
        });
    }
}
