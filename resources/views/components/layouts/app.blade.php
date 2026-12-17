@props(['title' => 'Dashboard'])
@php
    $me = auth()->user();
    $menu = match (true) {
        $me->hasRole('admin') => [
            ['Dashboard', 'dashboard', 'dashboard'],
            ['Catat setoran', 'deposits.create', 'deposits.create'],
            ['Riwayat setoran', 'deposits.index', ['deposits.index', 'deposits.show']],
            ['Penukaran poin', 'redemptions.index', 'redemptions.*'],
            ['Pengguna', 'users.index', 'users.*'],
            ['Kategori sampah', 'admin.categories.index', 'admin.categories.*'],
            ['Katalog sembako', 'admin.rewards.index', 'admin.rewards.*'],
            ['Laporan', 'admin.reports.index', 'admin.reports.*'],
        ],
        $me->hasRole('petugas') => [
            ['Dashboard', 'dashboard', 'dashboard'],
            ['Catat setoran', 'deposits.create', 'deposits.create'],
            ['Riwayat setoran', 'deposits.index', ['deposits.index', 'deposits.show']],
            ['Penukaran poin', 'redemptions.index', 'redemptions.*'],
            ['Nasabah', 'users.index', 'users.*'],
        ],
        default => [
            ['Dashboard', 'dashboard', 'dashboard'],
            ['Katalog sembako', 'catalog.index', 'catalog.*'],
            ['Riwayat setoran', 'deposits.index', ['deposits.index', 'deposits.show']],
            ['Penukaran saya', 'redemptions.index', 'redemptions.*'],
        ],
    };
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('components.layouts.head', ['title' => $title])
</head>
<body class="min-h-screen" x-data="{ open: false }">
    <div class="lg:flex min-h-screen">
        {{-- Sidebar --}}
        <aside class="lg:w-64 lg:shrink-0 text-white" style="background:var(--ink)">
            <div class="flex items-center justify-between px-5 py-4 lg:block">
                <a href="{{ route('dashboard') }}" class="display text-xl font-extrabold leading-tight block">
                    Bank Sampah<br class="hidden lg:block"> Digital
                </a>
                <button type="button" class="lg:hidden btn btn-sm" style="background:rgba(255,255,255,.12)" @click="open = !open" aria-label="Buka menu">Menu</button>
            </div>
            <nav class="px-3 pb-4 space-y-1 lg:block" :class="open ? 'block' : 'hidden'">
                @foreach ($menu as [$label, $route, $pattern])
                    <a href="{{ route($route) }}" class="navlink {{ request()->routeIs($pattern) ? 'navlink-active' : '' }}">{{ $label }}</a>
                @endforeach
                <div class="mt-6 pt-4 px-3 border-t border-white/10 text-sm">
                    <div class="font-semibold">{{ $me->name }}</div>
                    <div class="text-white/60">{{ $me->role->label() }}</div>
                    <form action="{{ route('logout') }}" method="POST" class="mt-3">
                        @csrf
                        <button class="btn btn-sm w-full" style="background:rgba(255,255,255,.12)">Keluar</button>
                    </form>
                </div>
            </nav>
        </aside>

        {{-- Konten --}}
        <main class="flex-1 min-w-0 p-5 lg:p-8">
            <div class="max-w-6xl mx-auto">
                <header class="mb-6 flex flex-wrap items-end justify-between gap-3">
                    <h1 class="text-2xl lg:text-3xl font-extrabold" style="color:var(--ink)">{{ $title }}</h1>
                    @isset($actions) <div class="flex gap-2">{{ $actions }}</div> @endisset
                </header>

                @if (session('success'))
                    <div class="mb-5 rounded-lg px-4 py-3 text-sm badge-green" role="status">{{ session('success') }}</div>
                @endif
                @if ($errors->has('general'))
                    <div class="mb-5 rounded-lg px-4 py-3 text-sm badge-red" role="alert">{{ $errors->first('general') }}</div>
                @endif

                {{ $slot }}
            </div>
        </main>
    </div>
    @stack('scripts')
</body>
</html>
