<x-layouts.app title="Katalog sembako">
    <div class="card p-4 mb-6 flex items-center justify-between">
        <span class="text-sm text-gray-600">Saldo poin Anda</span>
        <span class="display text-3xl font-extrabold" style="color:var(--ink)">{{ fmt_poin(auth()->user()->points_balance) }}</span>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($items as $item)
            @php
                $balance = auth()->user()->points_balance;
                $canAfford = $balance >= $item->points_cost;
            @endphp
            <article class="card p-5 flex flex-col">
                <h2 class="font-bold text-lg">{{ $item->name }}</h2>
                @if ($item->description) <p class="text-sm text-gray-600 mt-1">{{ $item->description }}</p> @endif
                <p class="display text-3xl font-extrabold mt-4" style="color:var(--leaf)">{{ fmt_poin($item->points_cost) }} <span class="text-sm font-semibold text-gray-500">poin / {{ $item->unit }}</span></p>
                <p class="hint">Stok: {{ $item->stock }} {{ $item->unit }}</p>

                <form method="POST" action="{{ route('redemptions.store') }}" class="mt-auto pt-4 flex gap-2"
                      onsubmit="return confirm(@js('Tukar poin dengan '.$item->name.'?'))">
                    @csrf
                    <input type="hidden" name="reward_item_id" value="{{ $item->id }}">
                    <input type="number" name="quantity" value="1" min="1" max="{{ max(1, $item->stock) }}" class="input w-20" aria-label="Jumlah">
                    <button class="btn btn-primary flex-1" @disabled($item->stock < 1 || ! $canAfford)>
                        @if ($item->stock < 1) Stok habis @elseif (! $canAfford) Poin kurang {{ fmt_poin($item->points_cost - $balance) }} @else Tukar @endif
                    </button>
                </form>
            </article>
        @empty
            <p class="text-gray-500">Katalog masih kosong.</p>
        @endforelse
    </div>
</x-layouts.app>
