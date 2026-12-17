<x-layouts.app title="Laporan setoran">
    <x-slot:actions>
        <a class="btn btn-ghost" href="{{ route('admin.reports.export', ['from' => $from->toDateString(), 'to' => $to->toDateString()]) }}">Ekspor CSV</a>
    </x-slot:actions>

    <form method="GET" class="card p-4 mb-6 flex flex-wrap gap-3 items-end">
        <div><label class="label" for="from">Dari tanggal</label><input id="from" type="date" name="from" value="{{ $from->toDateString() }}" class="input"></div>
        <div><label class="label" for="to">Sampai tanggal</label><input id="to" type="date" name="to" value="{{ $to->toDateString() }}" class="input"></div>
        <button class="btn btn-primary">Tampilkan</button>
        @error('to') <p class="err w-full">{{ $message }}</p> @enderror
    </form>

    <div class="grid lg:grid-cols-2 gap-6">
        <section class="card overflow-x-auto">
            <h2 class="font-bold text-lg p-5 pb-2">Per kategori</h2>
            <table class="data">
                <thead><tr><th>Kategori</th><th class="num">Berat</th><th class="num">Poin</th><th class="num">Nilai jual</th></tr></thead>
                <tbody>
                @forelse ($byCategory as $row)
                    <tr><td>{{ $row->name }}</td><td class="num">{{ fmt_kg((int) $row->grams) }}</td><td class="num">{{ fmt_poin($row->points) }}</td><td class="num">{{ fmt_rupiah($row->value) }}</td></tr>
                @empty
                    <tr><td colspan="4" class="text-gray-500">Tidak ada setoran pada periode ini.</td></tr>
                @endforelse
                </tbody>
                @if ($byCategory->isNotEmpty())
                    <tfoot><tr class="font-bold"><td>Total</td><td class="num">{{ fmt_kg((int) $byCategory->sum('grams')) }}</td><td class="num">{{ fmt_poin($byCategory->sum('points')) }}</td><td class="num">{{ fmt_rupiah($byCategory->sum('value')) }}</td></tr></tfoot>
                @endif
            </table>
        </section>

        <section class="card overflow-x-auto">
            <h2 class="font-bold text-lg p-5 pb-2">10 nasabah teraktif</h2>
            <table class="data">
                <thead><tr><th>Nasabah</th><th class="num">Setoran</th><th class="num">Berat</th><th class="num">Poin</th></tr></thead>
                <tbody>
                @forelse ($topNasabah as $row)
                    <tr><td>{{ $row->name }}</td><td class="num">{{ $row->trips }}×</td><td class="num">{{ fmt_kg((int) $row->grams) }}</td><td class="num">{{ fmt_poin($row->points) }}</td></tr>
                @empty
                    <tr><td colspan="4" class="text-gray-500">Tidak ada data.</td></tr>
                @endforelse
                </tbody>
            </table>
        </section>
    </div>
</x-layouts.app>
