@extends('layouts.app')
@section('content')
    <div class="flex justify-between mb-4">
        <h1 class="text-2xl font-bold">Daftar Produk</h1>
        <a href="{{ route('produk.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Tambah Produk</a>
    </div>

    <table class="w-full bg-white shadow rounded">
        <thead>
            <tr class="border-b">
                <th class="p-2 text-left">Gambar</th>
                <th class="p-2 text-left">Nama</th>
                <th class="p-2 text-left">Harga</th>
                <th class="p-2 text-left">Pemilik</th>
                <th class="p-2 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produks as $produk)
                <tr class="border-b">
                    <td class="p-2">
                        @if($produk->gambar)
                            <img src="{{ asset('storage/' . $produk->gambar) }}" class="w-16 h-16 object-cover rounded">
                        @else
                            <span class="text-gray-400">Tidak ada</span>
                        @endif
                    </td>
                    <td class="p-2">{{ $produk->nama }}</td>
                    <td class="p-2">Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                    <td class="p-2">{{ $produk->user->name }}</td>
                    <td class="p-2">
                        <a href="{{ route('produk.edit', $produk) }}" class="text-blue-600 mr-2">Edit</a>
                        <form action="{{ route('produk.destroy', $produk) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="p-4 text-center text-gray-400">Belum ada produk.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">{{ $produks->links() }}</div>
@endsection