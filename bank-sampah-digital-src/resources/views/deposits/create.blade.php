<x-layouts.app title="Catat setoran sampah">
    @php
        $rows = collect(old('items', []))
            ->map(fn ($r) => ['category' => $r['waste_category_id'] ?? '', 'weight' => $r['weight_kg'] ?? ''])
            ->values();
        $config = [
            'categories' => $categories->mapWithKeys(fn ($c) => [$c->id => ['ppk' => $c->points_per_kg, 'price' => $c->price_per_kg]]),
            'multipliers' => $multipliers,
            'nasabahId' => (string) old('user_id', $selectedNasabah),
            'rows' => $rows,
        ];
    @endphp

    <form method="POST" action="{{ route('deposits.store') }}" x-data="depositForm(@js($config))" class="grid lg:grid-cols-3 gap-6">
        @csrf
        <section class="lg:col-span-2 card p-5 space-y-5">
            <div>
                <label class="label" for="user_id">Nasabah</label>
                <select id="user_id" name="user_id" class="input" x-model="nasabahId" required>
                    <option value="">— pilih nasabah —</option>
                    @foreach ($nasabah as $n)
                        <option value="{{ $n->id }}">{{ $n->name }} ({{ $n->email }})</option>
                    @endforeach
                </select>
                @error('user_id') <p class="err">{{ $message }}</p> @enderror
                <p class="hint" x-show="nasabahId">Pengali level nasabah: <strong x-text="multiplier() + '%'"></strong></p>
                <p class="hint">Nasabah belum terdaftar? <a class="underline" href="{{ route('users.create') }}">Buat akun nasabah</a>.</p>
            </div>

            <div>
                <p class="label">Sampah yang disetor</p>
                @error('items') <p class="err mb-2">{{ $message }}</p> @enderror
                <template x-for="(row, i) in rows" :key="i">
                    <div class="grid grid-cols-12 gap-2 mb-2 items-start">
                        <div class="col-span-12 sm:col-span-6">
                            <select class="input" :name="`items[${i}][waste_category_id]`" x-model="row.category" required aria-label="Kategori sampah">
                                <option value="">— kategori —</option>
                                @foreach ($categories as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->points_per_kg }} poin/kg)</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-span-7 sm:col-span-3">
                            <input class="input" type="number" step="0.01" min="0.01" max="1000" inputmode="decimal" placeholder="Berat (kg)"
                                   :name="`items[${i}][weight_kg]`" x-model="row.weight" required aria-label="Berat dalam kilogram">
                        </div>
                        <div class="col-span-3 sm:col-span-2 text-sm pt-2 num"><span x-text="rowPoints(row)"></span> poin</div>
                        <button type="button" class="col-span-2 sm:col-span-1 btn btn-ghost btn-sm" @click="remove(i)" aria-label="Hapus baris">Hapus</button>
                    </div>
                </template>
                @foreach ($errors->get('items.*') as $messages) @foreach ($messages as $m) <p class="err">{{ $m }}</p> @endforeach @endforeach
                <button type="button" class="btn btn-ghost btn-sm mt-1" @click="add()">+ Tambah jenis sampah</button>
            </div>

            <x-field label="Catatan (opsional)" name="note" />
        </section>

        <aside class="card p-5 h-fit space-y-3 lg:sticky lg:top-6">
            <h2 class="font-bold text-lg">Ringkasan</h2>
            <dl class="text-sm space-y-2">
                <div class="flex justify-between"><dt>Total berat</dt><dd class="num font-semibold" x-text="totalKg() + ' kg'"></dd></div>
                <div class="flex justify-between"><dt>Estimasi nilai jual</dt><dd class="num font-semibold" x-text="rupiah(totalValue())"></dd></div>
                <div class="flex justify-between text-base"><dt>Poin untuk nasabah</dt><dd class="num font-extrabold" style="color:var(--leaf)" x-text="totalPoints()"></dd></div>
            </dl>
            <p class="hint">Angka ini estimasi. Poin final dihitung ulang oleh server saat disimpan.</p>
            <button class="btn btn-primary w-full">Simpan setoran</button>
        </aside>
    </form>

    @push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('depositForm', (config) => ({
                categories: config.categories,
                multipliers: config.multipliers,
                nasabahId: config.nasabahId || '',
                rows: config.rows.length ? config.rows : [{ category: '', weight: '' }],
                add() { this.rows.push({ category: '', weight: '' }); },
                remove(i) { this.rows.splice(i, 1); if (!this.rows.length) this.add(); },
                multiplier() { return Number(this.multipliers[this.nasabahId] ?? 100); },
                grams(r) { const w = parseFloat(r.weight); return w > 0 ? Math.round(w * 1000) : 0; },
                rowPoints(r) {
                    const c = this.categories[r.category];
                    return c ? Math.floor(this.grams(r) * c.ppk * this.multiplier() / 100000) : 0;
                },
                rowValue(r) {
                    const c = this.categories[r.category];
                    return c ? Math.round(this.grams(r) * c.price / 1000) : 0;
                },
                totalPoints() { return this.rows.reduce((s, r) => s + this.rowPoints(r), 0); },
                totalValue() { return this.rows.reduce((s, r) => s + this.rowValue(r), 0); },
                totalKg() { return (this.rows.reduce((s, r) => s + this.grams(r), 0) / 1000).toLocaleString('id-ID'); },
                rupiah(n) { return 'Rp ' + n.toLocaleString('id-ID'); },
            }));
        });
    </script>
    @endpush
</x-layouts.app>
