@php $editing = $category->exists; @endphp
<x-layouts.app :title="$editing ? 'Ubah kategori sampah' : 'Tambah kategori sampah'">
    <form method="POST" action="{{ $editing ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="card p-6 max-w-xl space-y-4">
        @csrf
        @if ($editing) @method('PUT') @endif
        <x-field label="Nama kategori" name="name" :value="$category->name" required autofocus />
        <x-field label="Deskripsi" name="description" type="textarea" :value="$category->description" />
        <div class="grid sm:grid-cols-2 gap-4">
            <x-field label="Poin per kg" name="points_per_kg" type="number" min="0" :value="$category->points_per_kg" required />
            <x-field label="Harga jual per kg (Rp)" name="price_per_kg" type="number" min="0" :value="$category->price_per_kg ?? 0" required hint="Harga jual ke pengepul, dipakai untuk estimasi nilai." />
        </div>
        <input type="hidden" name="is_active" value="0">
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active))> Aktif (muncul di form setoran)</label>
        <div class="flex gap-2"><button class="btn btn-primary">Simpan</button><a href="{{ route('admin.categories.index') }}" class="btn btn-ghost">Batal</a></div>
    </form>
</x-layouts.app>
