<x-layouts.app title="Dashboard admin">
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="card p-5"><p class="text-sm text-gray-500">Nasabah terdaftar</p><p class="display text-4xl font-extrabold">{{ fmt_poin($stats['nasabah']) }}</p></div>
        <div class="card p-5"><p class="text-sm text-gray-500">Sampah terkumpul</p><p class="display text-4xl font-extrabold">{{ fmt_kg($stats['grams']) }}</p></div>
        <div class="card p-5"><p class="text-sm text-gray-500">Poin diberikan</p><p class="display text-4xl font-extrabold">{{ fmt_poin($stats['issued']) }}</p></div>
        <div class="card p-5"><p class="text-sm text-gray-500">Poin ditukar</p><p class="display text-4xl font-extrabold">{{ fmt_poin($stats['redeemed']) }}</p>
            @if ($pending) <p class="hint">{{ $pending }} penukaran menunggu diserahkan</p> @endif</div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <section class="card p-5">
            <h2 class="font-bold text-lg mb-4">Berat per kategori</h2>
            @php $maxCat = max(1, (int) $byCategory->max('grams')); @endphp
            @forelse ($byCategory as $row)
                <div class="mb-3">
                    <div class="flex justify-between text-sm"><span>{{ $row->name }}</span><span class="num">{{ fmt_kg((int) $row->grams) }}</span></div>
                    <div class="h-2 rounded-full bg-gray-200 mt-1"><div class="h-2 rounded-full" style="width:{{ round($row->grams / $maxCat * 100) }}%;background:var(--leaf)"></div></div>
                </div>
            @empty
                <p class="text-sm text-gray-500">Belum ada data setoran.</p>
            @endforelse
        </section>

        <section class="card p-5">
            <h2 class="font-bold text-lg mb-4">Berat per bulan (6 bulan terakhir)</h2>
            @php $maxMonth = max(1, (int) $monthly->max('grams')); @endphp
            <div class="flex items-end gap-3 h-48">
                @foreach ($monthly as $m)
                    <div class="flex-1 flex flex-col items-center justify-end h-full">
                        <span class="text-xs mb-1">{{ fmt_kg($m['grams']) }}</span>
                        <div class="w-full rounded-t" style="height:{{ max(2, round($m['grams'] / $maxMonth * 100)) }}%;background:var(--coin)"></div>
                        <span class="text-xs text-gray-500 mt-2">{{ $m['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</x-layouts.app>
