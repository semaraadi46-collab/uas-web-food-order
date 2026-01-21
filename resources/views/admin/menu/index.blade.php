<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .success { color: green; font-weight: bold; }
        .pending { color: orange; font-weight: bold; }
    </style>
</head>
<body>
    
    {{-- --------------------------------------- --}}
    {{-- NAVIGASI ADMIN --}}
    {{-- --------------------------------------- --}}
    <div style="margin-bottom: 20px;">
        {{-- Pastikan ini mengarah ke OrderController@index --}}
        <a href="{{ route('admin.menu.index') }}" style="margin-right: 15px;">Manajemen Menu</a> 
        {{-- Ganti 'admin.orders.index' jika rute Anda berbeda, ini untuk halaman laporan pesanan --}}
        <a href="{{ route('admin.orders.index') }}">Laporan Pesanan</a> 
    </div>
    <hr>


    {{-- Perbaikan: Pengecekan menggunakan isset($orders) sudah benar untuk membedakan halaman --}}
    @php
        $isOrderPage = isset($orders);
        $isMenuPage = isset($menus); // Pengecekan tambahan untuk halaman Menu
    @endphp


    {{-- --------------------------------------- --}}
    {{-- 1. TAMPILKAN LAPORAN PESANAN --}}
    {{-- --------------------------------------- --}}
    @if ($isOrderPage)
    
        <h1>📋 Laporan Pesanan</h1>

        @if(session('success'))
            <p style="color: green; font-weight: bold;">{{ session('success') }}</p>
        @endif

        @if($orders->isEmpty())
            <p>Belum ada pesanan yang masuk.</p>
        @else
            <table border="1">
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Customer</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        {{-- Pastikan relasi $order->user terdefinisi --}}
                        <td>{{ $order->user->name ?? 'Pengguna Dihapus' }}</td> 
                        {{-- KODE HARGA SUDAH BENAR: Menggunakan number_format --}}
                        <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                        <td>
                            <span class="{{ strtolower($order->status) == 'pending' ? 'pending' : 'success' }}">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td>
                            {{-- PERBAIKAN: Menggunakan rute yang benar untuk Detail --}}
                            <a href="{{ route('admin.orders.show', $order->id) }}">Detail</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
        
    {{-- --------------------------------------- --}}
    {{-- 2. TAMPILKAN MANAJEMEN MENU --}}
    {{-- --------------------------------------- --}}
    {{-- Menggunakan elseif untuk memastikan hanya satu blok yang dieksekusi, dan menambahkan pengecekan $isMenuPage --}}
    @elseif ($isMenuPage)
    
        <h1>Daftar Menu Makanan</h1>

        @if (session('success'))
            <p style="color: green;">{{ session('success') }}</p>
        @endif

        <a href="{{ route('admin.menu.create') }}" style="padding: 10px; background-color: blue; color: white; text-decoration: none;">Tambah Menu Baru</a>
        <br><br>
        
        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @if($menus->isEmpty())
                    <tr>
                        <td colspan="6">Belum ada menu yang ditambahkan.</td>
                    </tr>
                @else
                    @foreach($menus as $menu) 
                    <tr>
                        <td>{{ $menu->id }}</td>
                        <td>
                            @if($menu->gambar)
                                {{-- PERBAIKAN: Pastikan Anda menggunakan nama kolom yang benar (misalnya $menu->gambar_menu) --}}
                                <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama }}" width="80">
                            @else
                                Tidak Ada Gambar
                            @endif
                        </td>
                        <td>{{ $menu->nama }}</td>
                        {{-- KODE HARGA SUDAH BENAR: Menggunakan number_format --}}
                        <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td> 
                        <td>{{ Str::limit($menu->deskripsi, 50) }}</td>
                        <td>
                            <a href="{{ route('admin.menu.edit', $menu->id) }}">Edit</a>
                            |
                            <form action="{{ route('admin.menu.destroy', $menu->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE') 
                                <button type="submit" onclick="return confirm('Yakin ingin menghapus menu {{ $menu->nama }}?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    
    @else
        {{-- Tampilan Default jika tidak ada variabel $orders atau $menus (misalnya halaman dashboard kosong) --}}
        <h1>Selamat Datang di Panel Admin</h1>
        <p>Silakan pilih menu navigasi di atas.</p>
    @endif
    
</body>
</html>