<x-layouts.app title="Kategori sampah">
    <x-slot:actions><a href="{{ route('admin.categories.create') }}" class="btn btn-primary">Tambah kategori</a></x-slot:actions>
    <div class="card overflow-x-auto">
        <table class="data">
            <thead><tr><th>Nama</th><th class="num">Poin / kg</th><th class="num">Harga jual / kg</th><th>Status</th><th class="num">Dipakai</th><th></th></tr></thead>
            <tbody>
            @foreach ($categories as $c)
                <tr>
                    <td>{{ $c->name }}@if ($c->description)<br><span class="text-xs text-gray-500">{{ $c->description }}</span>@endif</td>
                    <td class="num">{{ fmt_poin($c->points_per_kg) }}</td>
                    <td class="num">{{ fmt_rupiah($c->price_per_kg) }}</td>
                    <td><span class="badge {{ $c->is_active ? 'badge-green' : 'badge-gray' }}">{{ $c->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td class="num">{{ $c->deposit_items_count }}×</td>
                    <td class="num whitespace-nowrap">
                        <a href="{{ route('admin.categories.edit', $c) }}" class="btn btn-ghost btn-sm">Ubah</a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" class="inline" onsubmit="return confirm(@js('Hapus kategori '.$c->name.'?'))">
                            @csrf @method('DELETE') <button class="btn btn-ghost btn-sm">Hapus</button></form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</x-layouts.app>
