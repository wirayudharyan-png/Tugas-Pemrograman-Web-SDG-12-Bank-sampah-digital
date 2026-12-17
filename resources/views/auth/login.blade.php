<x-layouts.guest title="Masuk ke akun">
    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
        @csrf
        <x-field label="Email" name="email" type="email" required autofocus autocomplete="username" />
        <x-field label="Kata sandi" name="password" type="password" required autocomplete="current-password" />
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" value="1"> Ingat saya di perangkat ini</label>
        <button class="btn btn-primary w-full">Masuk</button>
    </form>
    <p class="mt-6 text-sm text-gray-600">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold underline" style="color:var(--leaf)">Daftar sebagai nasabah</a></p>

    @if (app()->environment('local'))
        <div class="mt-8 card p-4 text-xs text-gray-600">
            <p class="font-semibold mb-1">Akun demo (hanya tampil di mode local)</p>
            <p>admin@banksampah.test · petugas@banksampah.test · nasabah1@banksampah.test</p>
            <p>Kata sandi semuanya: <code>password</code></p>
        </div>
    @endif
</x-layouts.guest>
