<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; 

class MenuController extends Controller
{
    // ----------------------------------------------------
    // 1. READ (Menampilkan Daftar Menu)
    // ----------------------------------------------------
    public function index()
    {
        $menus = Menu::all(); 
        return view('admin.menu.index', compact('menus')); 
    }

    // ----------------------------------------------------
    // 2. CREATE (Menampilkan Form Tambah)
    // ----------------------------------------------------
    public function create()
    {
        return view('admin.menu.create');
    }

    // ----------------------------------------------------
    // 3. STORE (Menyimpan Data Baru)
    // ----------------------------------------------------
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|max:255',
            'deskripsi' => 'nullable',
            'harga' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', 
        ]);

        $data = $validatedData; 

        if ($request->hasFile('gambar')) {
            // Simpan gambar ke storage/app/public/menus
            $path = $request->file('gambar')->store('menus', 'public');
            // Tambahkan path ke array data yang akan disimpan
            $data['gambar'] = $path; 
        }

        Menu::create($data); 

        return redirect()->route('admin.menu.index')
                             ->with('success', 'Menu baru berhasil ditambahkan!');
    }

    // ----------------------------------------------------
    // 3.5. SHOW (Fungsi pencegah error 500)
    // ----------------------------------------------------
    public function show(Menu $menu)
    {
        // Tetap redirect ke index
        return redirect()->route('admin.menu.index');
    }

    // ----------------------------------------------------
    // 4. EDIT (Menampilkan Form Edit)
    // ----------------------------------------------------
    public function edit(Menu $menu)
    {
        return view('admin.menu.edit', compact('menu'));
    }

    // ----------------------------------------------------
    // 5. UPDATE (Memperbarui Data)
    // ----------------------------------------------------
    public function update(Request $request, Menu $menu)
    {
        $validatedData = $request->validate([ 
            'nama' => 'required|max:255',
            'deskripsi' => 'nullable',
            'harga' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', 
        ]);

        $data = $validatedData;

        if ($request->hasFile('gambar')) {
            // 1. Hapus gambar lama (cek apakah file ada sebelum menghapus)
            if ($menu->gambar && Storage::disk('public')->exists($menu->gambar)) {
                 Storage::disk('public')->delete($menu->gambar);
            }
            // 2. Simpan gambar baru
            $path = $request->file('gambar')->store('menus', 'public');
            $data['gambar'] = $path; // Tambahkan path baru ke array data
        }

        $menu->update($data); // Update menggunakan array data yang sudah dimodifikasi

        return redirect()->route('admin.menu.index') 
                             ->with('success', 'Menu berhasil diperbarui.');
    }
    
    // ----------------------------------------------------
    // 6. DELETE (Menghapus Data)
    // ----------------------------------------------------
    public function destroy(Menu $menu)
    {
        // Hapus gambar fisik dari storage sebelum menghapus data dari DB
        if ($menu->gambar && Storage::disk('public')->exists($menu->gambar)) {
            Storage::disk('public')->delete($menu->gambar);
        }

        $menu->delete();

        return redirect()->route('admin.menu.index')
                             ->with('success', 'Menu berhasil dihapus.');
    }
}