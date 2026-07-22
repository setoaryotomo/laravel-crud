@extends('layouts.app')
@section('content')
    <h1 class="text-2xl font-bold mb-4">Edit Produk</h1>

    <form method="POST" action="{{ route('produk.update', $produk) }}" enctype="multipart/form-data" class="bg-white p-6 rounded shadow max-w-lg">
        @csrf
        @method('PUT')

        <label class="block mb-1">Nama Produk</label>
        <input type="text" name="nama" class="w-full border p-2 mb-3 rounded" value="{{ old('nama', $produk->nama) }}">

        <label class="block mb-1">Deskripsi</label>
        <textarea name="deskripsi" class="w-full border p-2 mb-3 rounded">{{ old('deskripsi', $produk->deskripsi) }}</textarea>

        <label class="block mb-1">Harga</label>
        <input type="number" name="harga" class="w-full border p-2 mb-3 rounded" value="{{ old('harga', $produk->harga) }}">

        @if($produk->gambar)
            <img src="{{ asset('storage/' . $produk->gambar) }}" class="w-24 h-24 object-cover rounded mb-2">
        @endif

        <label class="block mb-1">Ganti Gambar (opsional)</label>
        <input type="file" name="gambar" class="w-full border p-2 mb-3 rounded">

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
    </form>
@endsection