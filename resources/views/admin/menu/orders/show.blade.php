<!DOCTYPE html>
<html>
<head>
    <title>Detail Pesanan #{{ $order->id }}</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .detail-box { border: 1px solid #ccc; padding: 15px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <a href="{{ route('admin.orders.index') }}">← Kembali ke Laporan</a>
    <h1>Detail Pesanan #{{ $order->id }}</h1>

    <div class="detail-box">
        <h3>Informasi Pesanan</h3>
        <p><strong>Customer:</strong> {{ $order->user->name }}</p>
        <p><strong>Total Pembayaran:</strong> Rp {{ number_format($order->total_harga, 0, ',', '.') }}</p>
        <p><strong>Status:</strong> {{ $order->status }}</p>
        <p><strong>Tanggal Pesan:</strong> {{ $order->created_at->format('d M Y H:i:s') }}</p>
    </div>
    
    <h3>Item yang Dipesan</h3>
    <table>
        <thead>
            <tr>
                <th>Nama Menu</th>
                <th>Harga Satuan</th>
                <th>Qty</th>
                <th>Subtotal Item</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->details as $detail)
            <tr>
                {{-- Mengakses nama menu melalui relasi detail.menu --}}
                <td>{{ $detail->menu->nama }}</td> 
                {{-- Di sini Anda perlu mengakses harga satuan yang disimpan di tabel details --}}
                {{-- KARENA ANDA MENYIMPAN SUBTOTAL, KITA AKAN TAMPILKAN HARGA DARI MENU ASLI --}}
                <td>Rp {{ number_format($detail->menu->harga, 0, ',', '.') }}</td> 
                <td>{{ $detail->qty }}</td>
                <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td> 
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>