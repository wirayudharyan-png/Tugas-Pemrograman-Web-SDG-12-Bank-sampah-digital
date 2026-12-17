<x-layouts.app title="Katalog sembako">
    <x-slot:actions><a href="{{ route('admin.rewards.create') }}" class="btn btn-primary">Tambah barang</a></x-slot:actions>
    <div class="card overflow-x-auto">
        <table class="data">
            <thead><tr><th>Barang</th><th class="num">Harga poin</th><th class="num">Stok</th><th>Status</th><th class="num">Ditukar</th><th></th></tr></thead>
            <tbody>
            @foreach ($rewards as $r)
                <tr>
                    <td>{{ $r->name }}@if ($r->description)<br><span class="text-xs text-gray-500">{{ $r->description }}</span>@endif</td>
                    <td class="num">{{ fmt_poin($r->points_cost) }} / {{ $r->unit }}</td>
                    <td class="num">{{ $r->stock }}</td>
                    <td><span class="badge {{ $r->is_active ? 'badge-green' : 'badge-gray' }}">{{ $r->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td class="num">{{ $r->redemptions_count }}×</td>
                    <td class="num whitespace-nowrap">
                        <a href="{{ route('admin.rewards.edit', $r) }}" class="btn btn-ghost btn-sm">Ubah</a>
                        <form method="POST" action="{{ route('admin.rewards.destroy', $r) }}" class="inline" onsubmit="return confirm(@js('Hapus '.$r->name.' dari katalog?'))">
                            @csrf @method('DELETE') <button class="btn btn-ghost btn-sm">Hapus</button></form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</x-layouts.app>
