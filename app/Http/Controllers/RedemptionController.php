<?php

namespace App\Http\Controllers;

use App\Http\Requests\RedeemRequest;
use App\Models\Redemption;
use App\Models\RewardItem;
use App\Services\RedemptionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class RedemptionController extends Controller
{
    public function __construct(private readonly RedemptionService $redemptions)
    {
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $term = trim((string) $request->query('q', ''));

        $items = Redemption::query()
            ->with(['user', 'rewardItem'])
            ->when(! $user->isStaff(), fn ($q) => $q->where('user_id', $user->id))
            ->when($user->isStaff() && $term !== '', function ($q) use ($term) {
                $q->where(fn ($w) => $w
                    ->where('code', 'like', "%{$term}%")
                    ->orWhereHas('user', fn ($n) => $n->where('name', 'like', "%{$term}%")));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->query('status')))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('redemptions.index', ['redemptions' => $items]);
    }

    public function store(RedeemRequest $request): RedirectResponse
    {
        $item = RewardItem::findOrFail($request->integer('reward_item_id'));

        $redemption = $this->redemptions->request($request->user(), $item, $request->integer('quantity'));

        return redirect()->route('redemptions.index')->with(
            'success',
            "Penukaran {$redemption->code} berhasil. Tunjukkan kode ini ke petugas untuk mengambil {$item->name}."
        );
    }

    public function complete(Request $request, Redemption $redemption): RedirectResponse
    {
        $this->redemptions->complete($redemption, $request->user());

        return back()->with('success', "Penukaran {$redemption->code} ditandai sudah diserahkan.");
    }

    public function cancel(Request $request, Redemption $redemption): RedirectResponse
    {
        Gate::authorize('cancel', $redemption);

        $this->redemptions->cancel($redemption, $request->user(), $request->input('reason'));

        return back()->with('success', "Penukaran {$redemption->code} dibatalkan. Poin dikembalikan.");
    }
}
