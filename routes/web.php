<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController; 
use App\Http\Controllers\Admin\MenuController; 
// Wajib: Import controller untuk laporan pesanan admin
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Middleware\IsAdmin; 


/*
|--------------------------------------------------------------------------
| Public Routes (Rute yang dapat diakses tanpa login)
|--------------------------------------------------------------------------
*/
// Rute Homepage Pelanggan: Menampilkan daftar menu
Route::get('/', [HomeController::class, 'index'])->name('home.index');


/*
|--------------------------------------------------------------------------
| Authenticated & Admin Routes
|--------------------------------------------------------------------------
| Semua rute di bawah ini hanya bisa diakses setelah pengguna login
*/
Route::middleware('auth')->group(function () {
    
    // // routes/web.php

// Route::get('/dashboard', function () {
//     return view('dashboard');a
// })->middleware(['verified'])->name('dashboard');
    // ----------------------------------------------------
    // RUTE KERANJANG BELANJA & CHECKOUT
    // ----------------------------------------------------
    Route::get('cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('cart/add/{menu}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('cart/remove/{menu}', [CartController::class, 'remove'])->name('cart.remove');
    // Rute Checkout: Menyimpan pesanan ke database
    Route::post('checkout', [CartController::class, 'checkout'])->name('checkout');


    // ----------------------------------------------------
    // RUTE ADMIN (Dilindungi oleh IsAdmin Middleware)
    // ----------------------------------------------------
    Route::group(['prefix' => 'admin', 'middleware' => [IsAdmin::class]], function () {
        
        // CRUD Menu
        Route::resource('menu', MenuController::class)->names('admin.menu');

        // Laporan Pesanan
        Route::get('orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
        Route::post('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.update-status');
    });

    // ----------------------------------------------------
    // RUTE PROFILE
    // ----------------------------------------------------
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';