<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Struk {{ $deposit->code }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
        h1 { font-size: 16px; margin: 0 0 2px; }
        .muted { color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 4px 3px; border-bottom: 1px solid #ccc; text-align: left; }
        .r { text-align: right; }
        .total td { font-weight: bold; border-top: 2px solid #111; border-bottom: 0; }
        .box { margin-top: 14px; padding: 8px; border: 1px dashed #666; }
    </style>
</head>
<body>
    <h1>Bank Sampah Digital</h1>
    <div class="muted">Struk setoran sampah anorganik</div>

    <p style="margin-top:12px">
        Kode: <strong>{{ $deposit->code }}</strong><br>
        Tanggal: {{ $deposit->deposited_at->translatedFormat('d F Y, H:i') }} WIB<br>
        Nasabah: {{ $deposit->nasabah->name }}<br>
        Petugas: {{ $deposit->officer->name }}
    </p>

    <table>
        <thead><tr><th>Kategori</th><th class="r">Berat</th><th class="r">Poin</th></tr></thead>
        <tbody>
        @foreach ($deposit->items as $item)
            <tr>
                <td>{{ $item->category->name }}</td>
                <td class="r">{{ fmt_kg($item->weight_grams) }}</td>
                <td class="r">{{ fmt_poin($item->points) }}</td>
            </tr>
        @endforeach
        <tr class="total"><td>Total</td><td class="r">{{ fmt_kg($deposit->total_weight_grams) }}</td><td class="r">{{ fmt_poin($deposit->total_points) }}</td></tr>
        </tbody>
    </table>

    <div class="box">
        Saldo poin saat ini: <strong>{{ fmt_poin($deposit->nasabah->points_balance) }}</strong><br>
        Level: {{ $deposit->nasabah->tier()->label }}
    </div>

    @if ($deposit->isVoid())
        <p style="color:#a00;margin-top:12px"><strong>SETORAN INI DIBATALKAN</strong></p>
    @endif
    <p class="muted" style="margin-top:14px">Terima kasih sudah memilah sampah.</p>
</body>
</html>
