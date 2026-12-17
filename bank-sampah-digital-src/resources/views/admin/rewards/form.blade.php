@php $editing = $reward->exists; @endphp
<x-layouts.app :title="$editing ? 'Ubah barang sembako' : 'Tambah barang sembako'">
    <form method="POST" action="{{ $editing ? route('admin.rewards.update', $reward) : route('admin.rewards.store') }}" class="card p-6 max-w-xl space-y-4">
        @csrf
        @if ($editing) @method('PUT') @endif
        <x-field label="Nama barang" name="name" :value="$reward->name" required autofocus />
        <x-field label="Deskripsi" name="description" type="textarea" :value="$reward->description" />
        <div class="grid sm:grid-cols-3 gap-4">
            <x-field label="Satuan" name="unit" :value="$reward->unit" required hint="mis. pak, liter, kg" />
            <x-field label="Harga (poin)" name="points_cost" type="number" min="1" :value="$reward->points_cost" required />
            <x-field label="Stok" name="stock" type="number" min="0" :value="$reward->stock ?? 0" required />
        </div>
        <input type="hidden" name="is_active" value="0">
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $reward->is_active))> Aktif (tampil di katalog nasabah)</label>
        <div class="flex gap-2"><button class="btn btn-primary">Simpan</button><a href="{{ route('admin.rewards.index') }}" class="btn btn-ghost">Batal</a></div>
    </form>
</x-layouts.app>
