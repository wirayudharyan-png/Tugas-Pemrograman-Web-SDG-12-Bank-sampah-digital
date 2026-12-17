<x-layouts.app title="Dashboard petugas">
    <x-slot:actions>
        <a href="{{ route('deposits.create') }}" class="btn btn-primary">Catat setoran baru</a>
    </x-slot:actions>

    <div class="grid sm:grid-cols-3 gap-4 mb-6">
        <div class="card p-5"><p class="text-sm text-gray-500">Setoran hari ini</p><p class="display text-4xl font-extrabold">{{ $todayCount }}</p></div>
        <div class="card p-5"><p class="text-sm text-gray-500">Berat terkumpul hari ini</p><p class="display text-4xl font-extrabold">{{ fmt_kg($todayGrams) }}</p></div>
        <div class="card p-5"><p class="text-sm text-gray-500">Penukaran menunggu</p><p class="display text-4xl font-extrabold">{{ $pending->count() }}</p></div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <section class="card">
            <h2 class="font-bold text-lg p-5 pb-2">Perlu diserahkan</h2>
            <table class="data">
                <thead><tr><th>Nasabah</th><th>Barang</th><th></th></tr></thead>
                <tbody>
                @forelse ($pending as $r)
                    <tr>
                        <td>{{ $r->user->name }}<br><span class="font-mono text-xs text-gray-500">{{ $r->code }}</span></td>
                        <td>{{ $r->rewardItem->name }} × {{ $r->quantity }}</td>
                        <td class="num">
                            <form method="POST" action="{{ route('redemptions.complete', $r) }}">@csrf @method('PATCH')
                                <button class="btn btn-primary btn-sm">Serahkan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-gray-500">Tidak ada penukaran yang menunggu.</td></tr>
                @endforelse
                </tbody>
            </table>
        </section>

        <section class="card">
            <h2 class="font-bold text-lg p-5 pb-2">Setoran terbaru</h2>
            <table class="data">
                <thead><tr><th>Kode</th><th>Nasabah</th><th class="num">Poin</th></tr></thead>
                <tbody>
                @forelse ($recent as $d)
                    <tr>
                        <td><a class="underline font-mono" href="{{ route('deposits.show', $d) }}">{{ $d->code }}</a></td>
                        <td>{{ $d->nasabah->name }}</td>
                        <td class="num">{{ fmt_poin($d->total_points) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-gray-500">Belum ada setoran.</td></tr>
                @endforelse
                </tbody>
            </table>
        </section>
    </div>
</x-layouts.app>
