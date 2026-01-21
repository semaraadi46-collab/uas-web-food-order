<!DOCTYPE html>
<html>
<head>
    <title>Edit Menu</title>
    <style>
        /* Gaya dasar agar tampilan form terlihat rapi tanpa Tailwind/Bootstrap */
        body { font-family: sans-serif; padding: 20px; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="number"], textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { padding: 10px 15px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .error { color: red; font-size: 0.9em; margin-top: 5px; }
    </style>
</head>
<body>

<div class="container">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1>Edit Menu: {{ $menu->nama }}</h1>
        <a href="{{ route('admin.menu.index') }}" style="text-decoration: none; color: #007bff;">
            Kembali ke Daftar Menu
        </a>
    </div>

    {{-- 
        PERHATIAN: 
        1. action: Mengarah ke rute update, dengan parameter ID menu.
        2. method: WAJIB POST.
        3. @method('PUT'): WAJIB ADA untuk spoofing method PUT/PATCH.
    --}}
    <form action="{{ route('admin.menu.update', $menu->id) }}" 
          method="POST" 
          enctype="multipart/form-data">
        
        @csrf 
        @method('PUT') 

        {{-- 1. Nama Menu --}}
        <div class="form-group">
            <label for="nama">Nama Menu:</label>
            {{-- Menggunakan $menu->nama untuk mengisi data lama --}}
            <input type="text" 
                   name="nama" 
                   id="nama" 
                   value="{{ old('nama', $menu->nama) }}" 
                   required>
            @error('nama')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        {{-- 2. Harga (Rp) --}}
        <div class="form-group">
            <label for="harga">Harga (Rp):</label>
            <input type="number" 
                   name="harga" 
                   id="harga" 
                   value="{{ old('harga', $menu->harga) }}" 
                   required
                   min="0">
            @error('harga')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        {{-- 3. Deskripsi --}}
        <div class="form-group">
            <label for="deskripsi">Deskripsi:</label>
            <textarea name="deskripsi" 
                      id="deskripsi" 
                      rows="4">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
            @error('deskripsi')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        {{-- 4. Gambar Menu --}}
        <div class="form-group">
            <label>Gambar Saat Ini:</label>
            @if($menu->gambar)
                {{-- Pastikan nama kolom gambar Anda adalah 'gambar' atau sesuaikan --}}
                <img src="{{ asset('storage/' . $menu->gambar) }}" alt="Gambar Menu" width="100" style="margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px;">
            @else
                <p style="font-style: italic;">Tidak ada gambar saat ini.</p>
            @endif

            <label for="gambar" style="margin-top: 10px;">Ganti Gambar Menu:</label>
            <input type="file" 
                   name="gambar" 
                   id="gambar" 
                   accept="image/*">
            @error('gambar')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tombol Submit --}}
        <div style="text-align: right;">
            <button type="submit" style="background-color: green;">
                Update Menu
            </button>
        </div>
    </form>
</div>
</body>
</html>