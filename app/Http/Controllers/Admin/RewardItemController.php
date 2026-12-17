<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RewardItemRequest;
use App\Models\RewardItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RewardItemController extends Controller
{
    public function index(): View
    {
        return view('admin.rewards.index', [
            'rewards' => RewardItem::withCount('redemptions')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.rewards.form', ['reward' => new RewardItem(['is_active' => true, 'unit' => 'pak'])]);
    }

    public function store(RewardItemRequest $request): RedirectResponse
    {
        RewardItem::create([...$request->validated(), 'is_active' => $request->boolean('is_active')]);

        return redirect()->route('admin.rewards.index')->with('success', 'Barang sembako ditambahkan ke katalog.');
    }

    public function edit(RewardItem $reward): View
    {
        return view('admin.rewards.form', compact('reward'));
    }

    public function update(RewardItemRequest $request, RewardItem $reward): RedirectResponse
    {
        $reward->update([...$request->validated(), 'is_active' => $request->boolean('is_active')]);

        return redirect()->route('admin.rewards.index')->with('success', 'Barang sembako diperbarui.');
    }

    public function destroy(RewardItem $reward): RedirectResponse
    {
        if ($reward->redemptions()->exists()) {
            return back()->withErrors(['general' => "{$reward->name} sudah pernah ditukar. Nonaktifkan saja lewat tombol Ubah."]);
        }

        $reward->delete();

        return back()->with('success', 'Barang sembako dihapus dari katalog.');
    }
}
