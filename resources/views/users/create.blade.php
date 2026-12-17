<x-layouts.app :title="auth()->user()->hasRole('admin') ? 'Tambah pengguna' : 'Tambah nasabah'">
    <form method="POST" action="{{ route('users.store') }}" class="card p-6 max-w-xl space-y-4">
        @csrf
        <x-field label="Nama lengkap" name="name" required autofocus />
        <x-field label="Email" name="email" type="email" required />
        @if (auth()->user()->hasRole('admin'))
            <div>
                <label class="label" for="role">Peran</label>
                <select id="role" name="role" class="input">
                    <option value="nasabah" @selected(old('role') === 'nasabah')>Nasabah</option>
                    <option value="petugas" @selected(old('role') === 'petugas')>Petugas</option>
                </select>
                @error('role') <p class="err">{{ $message }}</p> @enderror
            </div>
        @else
            <input type="hidden" name="role" value="nasabah">
        @endif
        <x-field label="Nomor HP" name="phone" type="tel" />
        <x-field label="Alamat" name="address" type="textarea" />
        <x-field label="Kata sandi awal" name="password" type="password" required hint="Minimal 8 karakter. Minta nasabah menggantinya setelah masuk." />
        <div class="flex gap-2"><button class="btn btn-primary">Simpan</button><a href="{{ route('users.index') }}" class="btn btn-ghost">Batal</a></div>
    </form>
</x-layouts.app>
