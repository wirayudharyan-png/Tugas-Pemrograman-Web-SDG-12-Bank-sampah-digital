<?php

namespace App\Http\Controllers;

use App\Enums\RedemptionStatus;
use App\Models\Deposit;
use App\Models\Redemption;
use App\Models\User;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly ReportService $reports)
    {
    }

    public function __invoke(Request $request): View
    {
        $user = $request->user();

        if ($user->hasRole('admin')) {
            return view('dashboard.admin', [
                'stats' => [
                    'nasabah' => User::nasabah()->count(),
                    'grams' => (int) Deposit::completed()->sum('total_weight_grams'),
                    'issued' => (int) Deposit::completed()->sum('total_points'),
                    'redeemed' => (int) Redemption::where('status', '!=', RedemptionStatus::Cancelled->value)->sum('points_spent'),
                ],
                'byCategory' => $this->reports->byCategory(),
                'monthly' => $this->reports->monthlyWeight(6),
                'pending' => Redemption::where('status', RedemptionStatus::Pending->value)->count(),
            ]);
        }

        if ($user->hasRole('petugas')) {
            return view('dashboard.petugas', [
                'todayCount' => Deposit::completed()->whereDate('deposited_at', today())->count(),
                'todayGrams' => (int) Deposit::completed()->whereDate('deposited_at', today())->sum('total_weight_grams'),
                'pending' => Redemption::with(['user', 'rewardItem'])
                    ->where('status', RedemptionStatus::Pending->value)->oldest()->limit(6)->get(),
                'recent' => Deposit::with('nasabah')->latest('deposited_at')->limit(6)->get(),
            ]);
        }

        return view('dashboard.nasabah', [
            'user' => $user,
            'tier' => $user->tier(),
            'nextTier' => $user->nextTier(),
            'deposits' => $user->deposits()->latest('deposited_at')->limit(5)->get(),
            'ledgers' => $user->pointLedgers()->latest()->limit(6)->get(),
            'pendingRedemptions' => $user->redemptions()->with('rewardItem')
                ->where('status', RedemptionStatus::Pending->value)->latest()->get(),
        ]);
    }
}
