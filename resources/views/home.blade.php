<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Selamat Datang di Food Order System</title>
    <style>
        body { font-family: sans-serif; margin: 0; padding: 20px; background-color: #f4f4f4; }
        .header { text-align: center; margin-bottom: 30px; }
        .header a { margin: 0 10px; text-decoration: none; color: #333; }
        .menu-container { display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; }
        .menu-item { background: white; border: 1px solid #ccc; border-radius: 8px; padding: 15px; width: 300px; box-shadow: 2px 2px 5px rgba(0,0,0,0.1); }
        .menu-item h3 { margin-top: 0; color: #007bff; }
        .menu-item p { color: #666; font-size: 0.9em; }
        .menu-item .price { font-weight: bold; color: #dc3545; font-size: 1.2em; margin: 10px 0; }
        .menu-item img { max-width: 100%; height: auto; border-radius: 4px; margin-bottom: 10px; }
        .order-btn { display: block; text-align: center; padding: 10px; background-color: #28a745; color: white; text-decoration: none; border-radius: 4px; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        
        {{-- Navigasi Otentikasi/Keranjang --}}
        @auth
            <a href="{{ route('home.index') }}">Home</a>
            <a href="{{ url('/cart') }}">Keranjang</a>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout ({{ Auth::user()->name }})</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        @else
            <a href="{{ route('home.index') }}">Home</a>
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
        @endauth
        
        <hr>
    </div>

    {{-- KODE PESAN FLASH (HANYA SEKALI) --}}
    @if(session('success'))
        <div style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; margin-bottom: 20px; text-align: center; border-radius: 4px; font-weight: bold;">
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 10px; margin-bottom: 20px; text-align: center; border-radius: 4px; font-weight: bold;">
            {{ session('error') }}
        </div>
    @endif
    
    {{-- JUDUL MENU (HANYA SEKALI) --}}
    <h2>Menu Hari Ini</h2>

    @if($menus->isEmpty())
        <p style="text-align: center;">Maaf, menu sedang tidak tersedia saat ini.</p>
    @endif
    
    {{-- DAFTAR MENU (HANYA SEKALI) --}}
    <div class="menu-container">
        @foreach($menus as $menu)
        <div class="menu-item">
            @if($menu->gambar)
                <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama }}">
            @else
                <div style="height: 150px; background-color: #e9e9e9; display: flex; align-items: center; justify-content: center;">[Tidak Ada Gambar]</div>
            @endif
            
            <h3>{{ $menu->nama }}</h3>
            <p>{{ $menu->deskripsi }}</p>
            <div class="price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</div>
            
            {{-- TOMBOL PESAN/LOGIN --}}
            @auth
            <form action="{{ route('cart.add', $menu->id) }}" method="POST">
                @csrf
                {{-- Tombol ini adalah Add to Cart Anda --}}
                <button type="submit" class="order-btn">Pesan Sekarang</button> 
            </form>
            @else
            <a href="{{ route('login') }}" class="order-btn" style="background-color: #ffc107; color: black;">Login untuk Memesan</a>
            @endauth
        </div>
        @endforeach
    </div>
</body>
</html>