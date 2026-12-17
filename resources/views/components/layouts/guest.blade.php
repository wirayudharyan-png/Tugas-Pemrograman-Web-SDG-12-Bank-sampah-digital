@props(['title' => 'Masuk'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('components.layouts.head', ['title' => $title])
</head>
<body>
    <div class="min-h-screen lg:grid lg:grid-cols-5">
        <section class="lg:col-span-2 text-white p-8 lg:p-12 flex flex-col justify-between" style="background:var(--ink)">
            <a href="{{ url('/') }}" class="display text-2xl font-extrabold">Bank Sampah Digital</a>
            <div class="my-10 lg:my-0">
                <p class="display text-3xl lg:text-4xl font-extrabold leading-tight">Setor sampah anorganik,<br>pulang bawa sembako.</p>
                <p class="mt-4 text-white/70 max-w-sm">Timbang, catat, kumpulkan poin. Tukar poin dengan beras, minyak, dan kebutuhan pokok lain di petugas bank sampah terdekat.</p>
            </div>
            <p class="text-xs text-white/50 hidden lg:block">SDG 12 · Konsumsi dan Produksi yang Bertanggung Jawab</p>
        </section>
        <section class="lg:col-span-3 flex items-center justify-center p-6 lg:p-12">
            <div class="w-full max-w-md">
                <h1 class="text-2xl font-extrabold mb-6" style="color:var(--ink)">{{ $title }}</h1>
                {{ $slot }}
            </div>
        </section>
    </div>
</body>
</html>
