@extends('layouts.app')
@section('content')
    <h1 class="text-2xl font-bold mb-4">Tambah Produk</h1>

    <form method="POST" action="{{ route('produk.store') }}" enctype="multipart/form-data" class="bg-white p-6 rounded shadow max-w-lg">
        @csrf
        <label class="block mb-1">Nama Produk</label>
        <input type="text" name="nama" class="w-full border p-2 mb-3 rounded" value="{{ old('nama') }}">

        <label class="block mb-1">Deskripsi</label>
        <textarea name="deskripsi" class="w-full border p-2 mb-3 rounded">{{ old('deskripsi') }}</textarea>

        <label class="block mb-1">Harga</label>
        <input type="number" name="harga" class="w-full border p-2 mb-3 rounded" value="{{ old('harga') }}">

        <label class="block mb-1">Gambar</label>
        <input type="file" name="gambar" class="w-full border p-2 mb-3 rounded">

        @if ($errors->any())
            <div class="bg-red-200 p-2 mb-3 rounded text-sm">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
    </form>
@endsection