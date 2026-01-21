<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    /**
     * Menyimpan pesanan dari Keranjang ke database.
     */
    public function store(Request $request)
    {
        // Pastikan pengguna sudah login
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Silakan login untuk menyelesaikan pesanan.');
        }

        // Ambil data keranjang dari Session
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect('/cart')->with('error', 'Keranjang Anda kosong.');
        }

        // 1. Hitung Total Harga
        $totalHarga = 0;
        foreach ($cart as $item) {
            $totalHarga += $item['harga'] * $item['qty'];
        }

        // 2. Transaksi Database (PENTING)
        DB::beginTransaction();

        try {
            // 3. Simpan data ke tabel orders (Header)
            $order = Order::create([
                'user_id' => Auth::id(),
                'total_harga' => $totalHarga, 
                'status' => 'Pending', 
                // Anda bisa menambahkan kolom lain seperti alamat, dll. di sini
            ]);

            // 4. Simpan data ke tabel order_details (Detail Item)
            foreach ($cart as $item) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'menu_id' => $item['id'],
                    'qty' => $item['qty'],
                    'harga_satuan' => $item['harga'],
                ]);
            }

            // 5. Kosongkan Keranjang (Session) dan Commit Transaksi
            session()->forget('cart');
            DB::commit();

            // 6. Redirect Sukses
            return redirect('/')->with('success', 'Pesanan Anda berhasil dibuat dan sedang diproses!');

        } catch (\Exception $e) {
            DB::rollBack();
            // Redirect Gagal
            return redirect('/cart')->with('error', 'Gagal memproses pesanan. Error: ' . $e->getMessage());
        }
    }
}