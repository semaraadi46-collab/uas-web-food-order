@extends('layouts.app') 

@section('content') 
<div class="container">
    <h1>Tambah Menu Baru</h1>
    <a href="{{ route('admin.menu.index') }}">Kembali ke Daftar Menu</a>
    <hr>

    {{-- Pesan Error Validation --}}
    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <label for="nama">Nama Menu:</label>
        <input type="text" id="nama" name="nama" required value="{{ old('nama') }}">

        <label for="harga">Harga (Rp):</label>
        <input type="number" id="harga" name="harga" required value="{{ old('harga') }}">
        
        <label for="deskripsi">Deskripsi:</label>
        <textarea id="deskripsi" name="deskripsi">{{ old('deskripsi') }}</textarea>
        
        <label for="gambar">Gambar Menu:</label>
        <input type="file" id="gambar" name="gambar">

        <button type="submit">Simpan Menu</button>
    </form>
</div>
@endsection