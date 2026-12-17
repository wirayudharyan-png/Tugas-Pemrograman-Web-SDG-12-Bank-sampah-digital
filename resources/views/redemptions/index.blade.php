<x-layouts.app :title="auth()->user()->isStaff() ? 'Penukaran poin' : 'Penukaran saya'">
    @if (auth()->user()->isStaff())
        <form method="GET" class="card p-4 mb-5 flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-52"><label class="label" for="q">Cari kode atau nama nasabah</label>
                <input id="q" name="q" value="{{ request('q') }}" class="input"></div>
            <div><label class="label" for="status">Status</label>
                <select id="status" name="status" class="input">
                    <option value="">Semua</option>
                    @foreach (\App\Enums\RedemptionStatus::cases() as $s)
                        <option value="{{ $s->value }}" @selected(request('status') === $s->value)>{{ $s->label() }}</option>
                    @endforeach
                </select></div>
            <button class="btn btn-ghost">Terapkan</button>
        </form>
    @endif

    <div class="card overflow-x-auto">
        <table class="data">
            <thead><tr>
                <th>Kode</th>@if (auth()->user()->isStaff()) <th>Nasabah</th> @endif
                <th>Barang</th><th class="num">Poin</th><th>Status</th><th></th>
            </tr></thead>
            <tbody>
            @forelse ($redemptions as $r)
                <tr>
                    <td class="font-mono">{{ $r->code }}<br><span class="text-xs text-gray-500 font-sans">{{ $r->created_at->translatedFormat('d M Y H:i') }}</span></td>
                    @if (auth()->user()->isStaff()) <td>{{ $r->user->name }}</td> @endif
                    <td>{{ $r->rewardItem->name }} × {{ $r->quantity }}</td>
                    <td class="num">{{ fmt_poin($r->points_spent) }}</td>
                    <td><span class="badge {{ $r->status->badge() }}">{{ $r->status->label() }}</span>
                        @if ($r->cancel_reason) <p class="text-xs text-gray-500 mt-1">{{ $r->cancel_reason }}</p> @endif</td>
                    <td class="num whitespace-nowrap">
                        @if ($r->isPending())
                            @if (auth()->user()->isStaff())
                                <form method="POST" action="{{ route('redemptions.complete', $r) }}" class="inline">@csrf @method('PATCH')
                                    <button class="btn btn-primary btn-sm">Serahkan</button></form>
                            @endif
                            <form method="POST" action="{{ route('redemptions.cancel', $r) }}" class="inline" onsubmit="return confirm('Batalkan penukaran ini? Poin akan dikembalikan.')">
                                @csrf @method('PATCH')
                                <button class="btn btn-ghost btn-sm">Batalkan</button></form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-gray-500 py-8 text-center">Belum ada penukaran.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $redemptions->links() }}</div>
</x-layouts.app>
