<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDepositRequest;
use App\Models\Deposit;
use App\Models\User;
use App\Models\WasteCategory;
use App\Services\DepositService;
use BankSampah\Poin\PoinCalculator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DepositController extends Controller
{
    public function __construct(
        private readonly DepositService $deposits,
        private readonly PoinCalculator $calculator,
    ) {
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $term = trim((string) $request->query('q', ''));

        $deposits = Deposit::query()
            ->with(['nasabah', 'officer'])
            ->when(! $user->isStaff(), fn ($q) => $q->where('user_id', $user->id))
            ->when($user->isStaff() && $term !== '', function ($q) use ($term) {
                $q->where(fn ($w) => $w
                    ->where('code', 'like', "%{$term}%")
                    ->orWhereHas('nasabah', fn ($n) => $n->where('name', 'like', "%{$term}%")));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->query('status')))
            ->latest('deposited_at')
            ->paginate(15)
            ->withQueryString();

        return view('deposits.index', compact('deposits'));
    }

    public function create(Request $request): View
    {
        $nasabah = User::nasabah()->orderBy('name')->get(['id', 'name', 'email', 'lifetime_weight_grams']);

        return view('deposits.create', [
            'nasabah' => $nasabah,
            'categories' => WasteCategory::active()->orderBy('name')->get(['id', 'name', 'points_per_kg', 'price_per_kg']),
            // id nasabah => pengali level (%), dipakai untuk estimasi poin di form
            'multipliers' => $nasabah->mapWithKeys(
                fn ($u) => [$u->id => $this->calculator->tierFor($u->lifetime_weight_grams)->multiplierPercent]
            ),
            'selectedNasabah' => $request->integer('nasabah') ?: null,
        ]);
    }

    public function store(StoreDepositRequest $request): RedirectResponse
    {
        $nasabah = User::nasabah()->findOrFail($request->integer('user_id'));

        $deposit = $this->deposits->record(
            $nasabah,
            $request->user(),
            $request->validated('items'),
            $request->validated('note'),
        );

        return redirect()->route('deposits.show', $deposit)->with(
            'success',
            "Setoran {$deposit->code} tercatat. {$deposit->total_points} poin ditambahkan ke {$nasabah->name}."
        );
    }

    public function show(Deposit $deposit): View
    {
        Gate::authorize('view', $deposit);

        return view('deposits.show', [
            'deposit' => $deposit->load(['items.category', 'nasabah', 'officer', 'voidedBy']),
        ]);
    }

    /** Struk setoran dalam format PDF (paket barryvdh/laravel-dompdf). */
    public function receipt(Deposit $deposit)
    {
        Gate::authorize('view', $deposit);

        $deposit->load(['items.category', 'nasabah', 'officer']);

        return Pdf::loadView('deposits.receipt', compact('deposit'))
            ->setPaper('a5')
            ->stream("struk-{$deposit->code}.pdf");
    }

    public function void(Request $request, Deposit $deposit): RedirectResponse
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:255']], [], ['reason' => 'alasan']);

        $this->deposits->void($deposit, $request->user(), $data['reason']);

        return redirect()->route('deposits.show', $deposit)->with('success', 'Setoran dibatalkan dan poin nasabah telah ditarik kembali.');
    }
}
