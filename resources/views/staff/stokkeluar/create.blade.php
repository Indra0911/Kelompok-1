@extends('layout.app')

@section('content')
    <div class="max-w-3xl mx-auto bg-white p-6 rounded shadow space-y-6">
        <h2 class="text-2xl font-bold text-red-600">Form Barang Keluar</h2>
        <form action="{{ route('stok-keluar.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block font-semibold">Tanggal</label>
                <input type="date" name="tanggal" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold">Produk</label>
                <select name="produk_id" class="w-full border rounded p-2" required>
                    @foreach ($produks as $produk)
                        <option value="{{ $produk->id }}">{{ $produk->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block font-semibold">Jumlah Keluar</label>
                <input type="number" name="jumlah" min="1" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold">Tujuan</label>
                <input type="text" name="tujuan" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold">Keterangan (opsional)</label>
                <textarea name="keterangan" class="w-full border rounded p-2"></textarea>
            </div>

            <button class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                Simpan Barang Keluar
            </button>
        </form>
    </div>
@endsection
