<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Struk #{{ $transaction->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .line { display:flex; justify-content:space-between; margin-bottom:8px; }
        .center { text-align:center; }
        .title { font-weight:700; margin-bottom:6px; }
    </style>
</head>
<body>
    <div class="center title">{{ config('app.name') }}</div>
    <div class="center">Tanggal: {{ $transaction->created_at->format('d M Y H:i') }}</div>

    <hr>

    @foreach($transaction->items as $it)
        <div class="line">
            <div>{{ $it->menu->nama_menu }} x {{ $it->jumlah }}</div>
            <div>Rp {{ number_format($it->subtotal,0,',','.') }}</div>
        </div>
    @endforeach

    <hr>

    <div class="line"><div>Subtotal</div><div>Rp {{ number_format($transaction->subtotal,0,',','.') }}</div></div>
    <div class="line"><div>Diskon</div><div>- Rp {{ number_format($transaction->diskon,0,',','.') }}</div></div>
    <div class="line"><div>Pajak (11%)</div><div>Rp {{ number_format($transaction->pajak,0,',','.') }}</div></div>
    <div class="line" style="font-weight:700;"><div>Total Akhir</div><div>Rp {{ number_format($transaction->total,0,',','.') }}</div></div>

</body>
</html>