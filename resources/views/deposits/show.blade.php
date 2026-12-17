<x-layouts.app :title="'Setoran '.$deposit->code">
    <x-slot:actions>
        <a href="{{ route('deposits.receipt', $deposit) }}" target="_blank" class="btn btn-ghost">Unduh struk PDF</a>
        <a href="{{ route('deposits.index') }}" class="btn btn-ghost">Kembali</a>
    </x-slot:actions>

    <div class="grid lg:grid-cols-3 gap-6">
        <section class="lg:col-span-2 card overflow-x-auto">
            <table class="data">
                <thead><tr><th>Kategori</th><th class="num">Berat</th><th class="num">Poin/kg</th><th class="num">Level</th><th class="num">Poin</th></tr></thead>
                <tbody>
                @foreach ($deposit->items as $item)
                    <tr>
                        <td>{{ $item->category->name }}</td>
                        <td class="num">{{ fmt_kg($item->weight_grams) }}</td>
                        <td class="num">{{ $item->points_per_kg }}</td>
                        <td class="num">{{ $item->multiplier_percent }}%</td>
                        <td class="num font-semibold">{{ fmt_poin($item->points) }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                    <tr><td class="font-bold">Total</td><td class="num font-bold">{{ fmt_kg($deposit->total_weight_grams) }}</td><td></td><td></td><td class="num font-bold">{{ fmt_poin($deposit->total_points) }}</td></tr>
                </tfoot>
            </table>
        </section>

        <aside class="space-y-4">
            <div class="card p-5 text-sm space-y-2">
                <div class="flex justify-between"><span class="text-gray-500">Status</span><span class="badge {{ $deposit->status->badge() }}">{{ $deposit->status->label() }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Nasabah</span><span>{{ $deposit->nasabah->name }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Petugas</span><span>{{ $deposit->officer->name }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Waktu</span><span>{{ $deposit->deposited_at->translatedFormat('d M Y H:i') }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Estimasi nilai jual</span><span>{{ fmt_rupiah($deposit->total_value) }}</span></div>
                @if ($deposit->note) <p class="pt-2 border-t">Catatan: {{ $deposit->note }}</p> @endif
                @if ($deposit->isVoid())
                    <p class="pt-2 border-t text-red-700">Dibatalkan oleh {{ $deposit->voidedBy?->name }} pada {{ $deposit->voided_at?->translatedFormat('d M Y H:i') }}. Alasan: {{ $deposit->void_reason }}</p>
                @endif
            </div>

            @if (auth()->user()->hasRole('admin') && ! $deposit->isVoid())
                <form method="POST" action="{{ route('admin.deposits.void', $deposit) }}" class="card p-5 space-y-3"
                      onsubmit="return confirm('Batalkan setoran ini? Poin nasabah akan ditarik kembali.')">
                    @csrf @method('PATCH')
                    <h2 class="font-bold">Batalkan setoran</h2>
                    <x-field label="Alasan" name="reason" required />
                    <button class="btn btn-danger w-full">Batalkan & tarik poin</button>
                </form>
            @endif
        </aside>
    </div>
</x-layouts.app>
