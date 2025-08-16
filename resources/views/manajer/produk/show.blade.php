@extends('layout.app')

@section('content')
    <div class="max-w-4xl mx-auto p-6 bg-white rounded shadow space-y-6">
        <h1 class="text-2xl font-bold text-gray-800">📝 Detail Produk</h1>

        <div class="grid grid-cols-2 gap-6 text-sm text-gray-700">
            <div>
                <strong>Nama Produk:</strong>
                <div class="mt-1">{{ $produk->nama }}</div>
            </div>
            <div>
                <strong>Kategori:</strong>
                <div class="mt-1">{{ $produk->kategori->nama ?? '-' }}</div>
            </div>
            <div>
                <strong>Supplier:</strong>
                <div class="mt-1">{{ $produk->supplier->nama ?? '-' }}</div>
            </div>
            <div>
                <strong>Harga Beli:</strong>
                <div class="mt-1">Rp {{ number_format($produk->harga_beli) }}</div>
            </div>
            <div>
                <strong>Harga Jual:</strong>
                <div class="mt-1">Rp {{ number_format($produk->harga_jual) }}</div>
            </div>
            <div>
                <strong>Stok Saat Ini:</strong>
                <div class="mt-1">{{ $produk->realstok }}</div>
            </div>
            <div>
                <strong>Stok Minimum:</strong>
                <div class="mt-1">{{ $produk->stok }}</div>
            </div>
            <div>
                <strong>Deskripsi:</strong>
                <div class="mt-1">{{ $produk->deskripsi ?? '-' }}</div>
            </div>
            <div class="col-span-2">
                <strong>Gambar:</strong><br>
                @if ($produk->gambar)
                    <img src="{{ asset('storage/' . $produk->gambar) }}" alt="gambar" class="h-40 mt-2 rounded shadow">
                @else
                    <span class="italic text-gray-400">Tidak ada gambar</span>
                @endif
            </div>
        </div>

        <div>
            <a href="{{ route('manajer.produk.index') }}" class="text-sm text-gray-600 hover:underline">← Kembali ke
                daftar</a>
        </div>
    </div>
@endsection
