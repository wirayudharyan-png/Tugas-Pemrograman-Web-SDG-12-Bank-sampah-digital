<x-layouts.guest title="Daftar sebagai nasabah">
    <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
        @csrf
        <x-field label="Nama lengkap" name="name" required autofocus />
        <x-field label="Email" name="email" type="email" required autocomplete="username" />
        <x-field label="Nomor HP" name="phone" type="tel" hint="Opsional, untuk konfirmasi pengambilan sembako." />
        <x-field label="Alamat" name="address" type="textarea" />
        <x-field label="Kata sandi" name="password" type="password" required hint="Minimal 8 karakter." autocomplete="new-password" />
        <x-field label="Ulangi kata sandi" name="password_confirmation" type="password" required autocomplete="new-password" />
        <button class="btn btn-primary w-full">Buat akun</button>
    </form>
    <p class="mt-6 text-sm text-gray-600">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold underline" style="color:var(--leaf)">Masuk</a></p>
</x-layouts.guest>
