<x-layouts.app :title="auth()->user()->hasRole('admin') ? 'Pengguna' : 'Nasabah'">
    <x-slot:actions><a href="{{ route('users.create') }}" class="btn btn-primary">{{ auth()->user()->hasRole('admin') ? 'Tambah pengguna' : 'Tambah nasabah' }}</a></x-slot:actions>

    <form method="GET" class="card p-4 mb-5 flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-52"><label class="label" for="q">Cari nama atau email</label><input id="q" name="q" value="{{ request('q') }}" class="input"></div>
        @if (auth()->user()->hasRole('admin'))
            <div><label class="label" for="role">Peran</label>
                <select id="role" name="role" class="input"><option value="">Semua</option>
                    @foreach (\App\Enums\Role::cases() as $r)<option value="{{ $r->value }}" @selected(request('role') === $r->value)>{{ $r->label() }}</option>@endforeach
                </select></div>
        @endif
        <button class="btn btn-ghost">Terapkan</button>
    </form>

    <div class="card overflow-x-auto">
        <table class="data">
            <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th class="num">Saldo poin</th><th class="num">Total berat</th><th></th></tr></thead>
            <tbody>
            @foreach ($users as $u)
                <tr>
                    <td>{{ $u->name }}<br><span class="text-xs text-gray-500">{{ $u->phone }}</span></td>
                    <td>{{ $u->email }}</td>
                    <td><span class="badge badge-gray">{{ $u->role->label() }}</span></td>
                    <td class="num">{{ $u->role->value === 'nasabah' ? fmt_poin($u->points_balance) : '—' }}</td>
                    <td class="num">{{ $u->role->value === 'nasabah' ? fmt_kg($u->lifetime_weight_grams) : '—' }}</td>
                    <td class="num">@if ($u->role->value === 'nasabah')<a class="btn btn-ghost btn-sm" href="{{ route('deposits.create', ['nasabah' => $u->id]) }}">Catat setoran</a>@endif</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $users->links() }}</div>
</x-layouts.app>
