<x-layouts.app :title="'Halo, '.\Illuminate\Support\Str::of($user->name)->before(' ')">
    <div class="grid lg:grid-cols-5 gap-6">
        {{-- Buku tabungan poin --}}
        <section class="lg:col-span-3 card overflow-hidden">
            <div class="h-3" style="background:repeating-linear-gradient(90deg,var(--ink) 0 14px,var(--leaf) 14px 28px)"></div>
            <div class="p-6">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Saldo poin</p>
                        <p class="display text-6xl font-extrabold leading-none mt-1" style="color:var(--ink)">{{ fmt_poin($user->points_balance) }}</p>
                    </div>
                    <span class="badge" style="background:var(--coin);color:#3d2700">Level {{ $tier->label }} · {{ $tier->multiplierPercent }}%</span>
                </div>
                <div class="mt-6 border-t border-dashed pt-4 grid sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">Total sampah disetor</p>
                        <p class="font-semibold text-lg">{{ fmt_kg($user->lifetime_weight_grams) }}</p>
                    </div>
                    <div>
                        @if ($nextTier)
                            @php $pct = min(100, round($user->lifetime_weight_grams / max(1, $nextTier->minGrams) * 100)); @endphp
                            <p class="text-gray-500">Menuju level {{ $nextTier->label }} ({{ fmt_kg($nextTier->minGrams) }})</p>
                            <div class="mt-2 h-2 rounded-full bg-gray-200" role="progressbar" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="h-2 rounded-full" style="width:{{ $pct }}%;background:var(--leaf)"></div>
                            </div>
                            <p class="hint">Kurang {{ fmt_kg($nextTier->minGrams - $user->lifetime_weight_grams) }} lagi, poin setoran jadi {{ $nextTier->multiplierPercent }}%.</p>
                        @else
                            <p class="text-gray-500">Level tertinggi</p>
                            <p class="font-semibold">Anda sudah mencapai {{ $tier->label }}.</p>
                        @endif
                    </div>
                </div>
                <a href="{{ route('catalog.index') }}" class="btn btn-primary mt-6">Tukar poin dengan sembako</a>
            </div>
        </section>

        {{-- Penukaran menunggu --}}
        <section class="lg:col-span-2 card p-5">
            <h2 class="font-bold text-lg mb-3">Siap diambil</h2>
            @forelse ($pendingRedemptions as $r)
                <div class="py-3 border-b last:border-0">
                    <p class="font-semibold">{{ $r->rewardItem->name }} × {{ $r->quantity }}</p>
                    <p class="text-sm text-gray-500">Kode <span class="font-mono">{{ $r->code }}</span> — tunjukkan ke petugas.</p>
                </div>
            @empty
                <p class="text-sm text-gray-500">Belum ada penukaran yang menunggu. Poin Anda bisa ditukar di katalog.</p>
            @endforelse
        </section>

        <section class="lg:col-span-3 card">
            <div class="p-5 pb-2 flex justify-between items-center">
                <h2 class="font-bold text-lg">Setoran terakhir</h2>
                <a href="{{ route('deposits.index') }}" class="text-sm underline" style="color:var(--leaf)">Lihat semua</a>
            </div>
            <div class="overflow-x-auto">
            <table class="data">
                <thead><tr><th>Kode</th><th>Tanggal</th><th class="num">Berat</th><th class="num">Poin</th></tr></thead>
                <tbody>
                @forelse ($deposits as $d)
                    <tr>
                        <td><a class="underline font-mono" href="{{ route('deposits.show', $d) }}">{{ $d->code }}</a></td>
                        <td>{{ $d->deposited_at->translatedFormat('d M Y') }}</td>
                        <td class="num">{{ fmt_kg($d->total_weight_grams) }}</td>
                        <td class="num">+{{ fmt_poin($d->total_points) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-gray-500">Belum ada setoran. Bawa sampah anorganik terpilah ke bank sampah terdekat.</td></tr>
                @endforelse
                </tbody>
            </table>
            </div>
        </section>

        <section class="lg:col-span-2 card p-5">
            <h2 class="font-bold text-lg mb-3">Mutasi poin</h2>
            @forelse ($ledgers as $l)
                <div class="flex justify-between gap-3 py-2 border-b last:border-0 text-sm">
                    <div>
                        <p>{{ $l->description }}</p>
                        <p class="text-xs text-gray-500">{{ $l->created_at->translatedFormat('d M Y H:i') }}</p>
                    </div>
                    <span class="font-semibold num {{ $l->points >= 0 ? 'text-green-700' : 'text-red-700' }}">{{ $l->points >= 0 ? '+' : '' }}{{ fmt_poin($l->points) }}</span>
                </div>
            @empty
                <p class="text-sm text-gray-500">Belum ada mutasi poin.</p>
            @endforelse
        </section>
    </div>
</x-layouts.app>
