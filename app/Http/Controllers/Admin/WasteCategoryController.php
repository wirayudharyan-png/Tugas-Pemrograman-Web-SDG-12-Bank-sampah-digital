<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\WasteCategoryRequest;
use App\Models\WasteCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WasteCategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => WasteCategory::withCount('depositItems')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.form', ['category' => new WasteCategory(['is_active' => true])]);
    }

    public function store(WasteCategoryRequest $request): RedirectResponse
    {
        WasteCategory::create([...$request->validated(), 'is_active' => $request->boolean('is_active')]);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori sampah ditambahkan.');
    }

    public function edit(WasteCategory $category): View
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(WasteCategoryRequest $request, WasteCategory $category): RedirectResponse
    {
        $category->update([...$request->validated(), 'is_active' => $request->boolean('is_active')]);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori sampah diperbarui.');
    }

    public function destroy(WasteCategory $category): RedirectResponse
    {
        // Kategori yang sudah dipakai transaksi tidak boleh dihapus (menjaga riwayat) -> nonaktifkan saja.
        if ($category->depositItems()->exists()) {
            return back()->withErrors(['general' => "Kategori {$category->name} sudah dipakai transaksi. Nonaktifkan saja lewat tombol Ubah."]);
        }

        $category->delete();

        return back()->with('success', 'Kategori sampah dihapus.');
    }
}
