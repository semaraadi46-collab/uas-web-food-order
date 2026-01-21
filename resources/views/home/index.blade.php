{{-- file: resources/views/home/index.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Order System</title>
    {{-- Memuat asset CSS dan JS dari Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js']) 
</head>
<body class="bg-gray-100">

    {{-- HEADER/NAVIGASI --}}
    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <h1 class="text-3xl font-bold text-gray-900">
                Food Order System
            </h1>
            <nav class="space-x-4">
                <a href="{{ route('home.index') }}" class="text-gray-600 hover:text-gray-900 font-medium">Home</a>
                {{-- Cek apakah pengguna sudah login --}}
                @auth
                    <a href="{{ route('dashboard') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">Login</a>
                    <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">Register</a>
                @endauth
            </nav>
        </div>
    </header>

    {{-- KONTEN UTAMA: DAFTAR MENU --}}
    <main class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Menu Kami Hari Ini</h2>
            
            @if ($menus->isEmpty())
                <p class="text-center text-gray-500">Saat ini belum ada menu yang tersedia. Silakan login sebagai Admin untuk menambah menu.</p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach ($menus as $menu)
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden transition transform hover:scale-[1.02]">
                            {{-- Menampilkan gambar menu. Pastikan path asset($menu->gambar) benar --}}
                            <img src="{{ asset($menu->gambar) }}" alt="{{ $menu->nama }}" class="w-full h-48 object-cover">
                            <div class="p-4">
                                <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $menu->nama }}</h3>
                                {{-- Membatasi deskripsi --}}
                                <p class="text-gray-600 text-sm mb-3 h-12 overflow-hidden">{{ Str::limit($menu->deskripsi, 80) }}</p>
                                <div class="flex justify-between items-center">
                                    <span class="text-2xl font-bold text-green-600">
                                        Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                    </span>
                                    {{-- Tombol Pesan/Keranjang (Akan berfungsi di tahap berikutnya) --}}
                                    <form action="{{ route('cart.add', $menu) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="bg-indigo-500 text-white py-1 px-3 rounded-lg hover:bg-indigo-600 font-medium">
                                            Pesan
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </main>
    
    {{-- FOOTER --}}
    <footer class="mt-12 py-4 bg-gray-800 text-white text-center">
        <p>&copy; 2024 Food Order System. All rights reserved.</p>
    </footer>

</body>
</html>