<?php

namespace App\Http\Controllers;

use App\Models\Menu; 
use App\Models\Order; 
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB; 

class CartController extends Controller
{
    // Function DRY: Untuk menghitung total 
    protected function calculateTotal(array $cart)
    {
        return array_sum(array_map(function($item) {
            return $item['harga'] * $item['quantity'];
        }, $cart));
    }

    // ... (index, add, remove function Anda tidak diubah) ...
    public function index()
    {
        $cart = Session::get('cart', []);
        $totalPrice = $this->calculateTotal($cart); 
        return view('cart.index', compact('cart', 'totalPrice')); 
    }

    public function add(Request $request, Menu $menu)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login untuk menambahkan menu ke keranjang.');
        }

        $cart = Session::get('cart', []); 
        $quantity = $request->input('quantity', 1);

        if (isset($cart[$menu->id])) {
            $cart[$menu->id]['quantity'] += $quantity;
        } else {
            $cart[$menu->id] = [
                "id" => $menu->id,
                "nama" => $menu->nama,
                "quantity" => $quantity,
                "harga" => $menu->harga,
                "gambar" => $menu->gambar
            ];
        }

        Session::put('cart', $cart);
        return redirect()->back()->with('success', $menu->nama . ' berhasil ditambahkan ke keranjang!');
    }

    public function remove(Menu $menu)
    {
        $cart = Session::get('cart');

        if (isset($cart[$menu->id])) {
            unset($cart[$menu->id]);
            Session::put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Item berhasil dihapus dari keranjang.');
    }


    // ----------------------------------------------------
    // 4. Proses Checkout / Pemesanan (CHECKOUT) - KODE FINAL KOREKSI
    // ----------------------------------------------------
    public function checkout()
    {
        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda kosong.');
        }

        try {
            DB::beginTransaction(); 

            $finalTotalAmount = 0;
            $orderItems = [];

            foreach ($cart as $item) {
                $menu = Menu::find($item['id']); 

                if (!$menu) {
                    throw new \Exception("Menu ID {$item['id']} tidak ditemukan.");
                }

                $subtotal = $menu->harga * $item['quantity'];
                $finalTotalAmount += $subtotal;

                // KOREKSI: Menyimpan subtotal yang dihitung ke array
                $orderItems[] = [
                    'menu_id' => $menu->id,
                    'quantity' => $item['quantity'],
                    'subtotal' => $subtotal, // Menyimpan subtotal
                ];
            }

            // 4. Buat data Order (Header Pesanan)
            $order = Order::create([ 
                'user_id' => auth()->id(),
                'total_harga' => $finalTotalAmount, 
                'status' => 'Pending', 
            ]);

            // 5. Buat data Order Details (Item Pesanan)
            foreach ($orderItems as $item) {
                OrderDetail::create([ 
                    'order_id' => $order->id,
                    'menu_id' => $item['menu_id'],
                    'qty' => $item['quantity'],
                    'subtotal' => $item['subtotal'], // Menggunakan 'subtotal' sesuai nama kolom
                ]);
            }

            // 6. Hapus Keranjang (Clear Session)
            Session::forget('cart');

            DB::commit(); 

        } catch (\Exception $e) {
            DB::rollBack(); 
            // Tambahkan logging error yang lebih baik di lingkungan nyata
            return redirect()->route('cart.index')
                             ->with('error', 'Gagal memproses pesanan. Error: ' . $e->getMessage());
        }

        return redirect()->route('home.index')
            ->with('success', 'Pesanan Anda dengan ID #' . $order->id . ' berhasil dibuat. Kami akan segera memprosesnya.');
    }
}