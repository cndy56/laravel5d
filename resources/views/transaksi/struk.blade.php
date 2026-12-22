{{-- Tidak memakai layout AdminLTE supaya yang tercetak hanya struknya --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk {{ $transaction->code }}</title>
    <style>
        body { background: #fff5f8; color: #222; font: 14px/1.5 'Courier New', monospace; margin: 0; padding: 24px 12px; }
        .struk { background: #fff; margin: 0 auto; max-width: 300px; padding: 20px; }
        .tengah { text-align: center; }
        h1 { font-size: 20px; margin: 0; }
        hr { border: 0; border-top: 1px dashed #999; margin: 12px 0; }
        .baris { display: flex; justify-content: space-between; gap: 12px; }
        .total { font-size: 16px; font-weight: bold; }
        .tombol { margin: 16px auto; text-align: center; }
        .tombol a, .tombol button { background: #fff; border: 1px solid #a3525f; border-radius: 4px; color: #a3525f; cursor: pointer; display: inline-block; font: 14px sans-serif; margin: 4px; padding: 8px 14px; text-decoration: none; }
        .tombol button { background: #a3525f; color: #fff; }
        @media print {
            body { background: #fff; padding: 0; }
            .struk { margin: 0; padding: 0; }
            .tombol { display: none; }
        }
    </style>
</head>
<body>
    <div class="struk">
        <div class="tengah">
            <h1>BeautyStock</h1>
            <div>Skincare &amp; Makeup</div>
        </div>
        <hr>
        <div>{{ $transaction->code }}</div>
        <div>{{ $transaction->created_at->format('d/m/Y H:i') }}</div>
        <div>Kasir: {{ $transaction->user->name }}</div>
        <hr>
        @foreach ($transaction->details as $detail)
            <div>{{ $detail->product->name }}</div>
            <div class="baris">
                <span>{{ $detail->quantity }} x {{ number_format($detail->price, 0, ',', '.') }}</span>
                <span>{{ number_format($detail->subtotal, 0, ',', '.') }}</span>
            </div>
        @endforeach
        <hr>
        <div class="baris"><span>Subtotal</span><span>{{ number_format($transaction->subtotal, 0, ',', '.') }}</span></div>
        @if ($transaction->discount > 0)
            <div class="baris"><span>Diskon</span><span>-{{ number_format($transaction->discount, 0, ',', '.') }}</span></div>
        @endif
        <div class="baris total"><span>Total</span><span>Rp {{ number_format($transaction->total, 0, ',', '.') }}</span></div>
        <div class="baris"><span>Bayar</span><span>{{ number_format($transaction->paid, 0, ',', '.') }}</span></div>
        <div class="baris"><span>Kembali</span><span>{{ number_format($transaction->change, 0, ',', '.') }}</span></div>
        <hr>
        <div class="tengah">Terima kasih sudah berbelanja!</div>
    </div>

    <div class="tombol">
        <button type="button" onclick="window.print()">Cetak Struk</button>
        <a href="{{ route('kasir.index') }}">Transaksi Baru</a>
        <a href="{{ route('transaksi.index') }}">Riwayat</a>
    </div>
</body>
</html>
