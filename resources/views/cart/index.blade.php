<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja | Food Order System</title>
    {{-- Asumsi Anda menggunakan Vite untuk Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    {{-- HEADER/NAVIGASI Sederhana --}}
    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
            <h1 class="text-3xl font-bold text-gray-900">Keranjang Belanja</h1>
            <nav class="space-x-4">
                {{-- KOREKSI: Hanya tampilkan satu link kembali ke Home/Lanjut Belanja --}}
                <a href="{{ route('home.index') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">Lanjut Belanja / Home</a>
            </nav>
        </div>
    </header>

    <main class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                
                {{-- Menampilkan pesan sukses dari CartController --}}
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif
                
                {{-- Ambil data keranjang dari Session dan inisialisasi total --}}
                @php $cart = session('cart', []); $total = 0; @endphp
                
                @if(empty($cart))
                    {{-- Tampilan jika keranjang kosong --}}
                    <div class="text-center py-10">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13h10l4-8H5.4M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Keranjang Anda Kosong</h3>
                        <p class="mt-1 text-sm text-gray-500">
                          Silakan kembali ke halaman utama untuk mulai memesan.
                        </p>
                        <div class="mt-6">
                          <a href="{{ route('home.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Pesan Sekarang
                          </a>
                        </div>
                    </div>
                @else
                    {{-- Tampilan jika keranjang berisi item --}}
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Menu</th>
                                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                                <th class="px-6 py-3 bg-gray-50">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($cart as $id => $details)
                                @php $subtotal = $details['harga'] * $details['quantity']; $total += $subtotal; @endphp
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap flex items-center">
                                        {{-- Asumsi field 'gambar' di MenuController menyimpan path gambar yang benar --}}
                                        <img src="{{ asset($details['gambar'] ?? 'placeholder.jpg') }}" alt="{{ $details['nama'] }}" class="h-10 w-10 rounded mr-3 object-cover">
                                        <div class="text-sm font-medium text-gray-900">{{ $details['nama'] }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Rp {{ number_format($details['harga'], 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $details['quantity'] }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-green-600">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        {{-- Form untuk menghapus item --}}
                                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-right text-base font-bold text-gray-900">TOTAL</td>
                                <td colspan="2" class="px-6 py-4 text-left text-2xl font-extrabold text-indigo-600">
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                    
                    {{-- Tombol Checkout --}}
                    <div class="mt-6 text-right">
                        {{-- HARUS DIBUNGKUS DENGAN FORM POST --}}
                        <form action="{{ route('checkout') }}" method="POST"> 
                            @csrf
                            <button type="submit" class="px-6 py-3 border border-transparent shadow-sm text-base font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                Checkout (Tahap Selanjutnya)
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </main>

    {{-- FOOTER --}}
    <footer class="mt-12 py-4 bg-gray-800 text-white text-center">
        <p>&copy; 2024 Food Order System. All rights reserved.</p>
    </footer>

</body>
</html>