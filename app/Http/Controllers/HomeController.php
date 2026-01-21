<?php

namespace App\Http\Controllers;

use App\Models\Menu; // Jangan lupa import model Menu
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Menampilkan daftar semua menu untuk halaman utama customer.
     */
    public function index()
    {
        // Ambil semua data menu dari database
        $menus = Menu::all();
        
        // Arahkan ke view home.blade.php dan kirimkan data menu
        return view('home', compact('menus'));
    }
}