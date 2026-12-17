<x-layouts.app title="Riwayat setoran">
    @if (auth()->user()->isStaff())
        <x-slot:actions><a href="{{ route('deposits.create') }}" class="btn btn-primary">Catat setoran baru</a></x-slot:actions>
        <form method="GET" class="card p-4 mb-5 flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-52"><label class="label" for="q">Cari kode atau nama nasabah</label>
                <input id="q" name="q" value="{{ request('q') }}" class="input"></div>
            <div><label class="label" for="status">Status</label>
                <select id="status" name="status" class="input">
                    <option value="">Semua</option>
                    @foreach (\App\Enums\DepositStatus::cases() as $s)
                        <option value="{{ $s->value }}" @selected(request('status') === $s->value)>{{ $s->label() }}</option>
                    @endforeach
                </select></div>
            <button class="btn btn-ghost">Terapkan</button>
        </form>
    @endif

    <div class="card overflow-x-auto">
        <table class="data">
            <thead><tr>
                <th>Kode</th><th>Tanggal</th>@if (auth()->user()->isStaff()) <th>Nasabah</th> @endif
                <th class="num">Berat</th><th class="num">Poin</th><th>Status</th>
            </tr></thead>
            <tbody>
            @forelse ($deposits as $d)
                <tr>
                    <td><a href="{{ route('deposits.show', $d) }}" class="underline font-mono">{{ $d->code }}</a></td>
                    <td>{{ $d->deposited_at->translatedFormat('d M Y H:i') }}</td>
                    @if (auth()->user()->isStaff()) <td>{{ $d->nasabah->name }}</td> @endif
                    <td class="num">{{ fmt_kg($d->total_weight_grams) }}</td>
                    <td class="num">{{ fmt_poin($d->total_points) }}</td>
                    <td><span class="badge {{ $d->status->badge() }}">{{ $d->status->label() }}</span></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-gray-500 py-8 text-center">Belum ada setoran yang cocok.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $deposits->links() }}</div>
</x-layouts.app>
