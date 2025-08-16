@extends('layout.app')

@section('content')
    <div class="max-w-3xl mx-auto bg-white p-6 rounded shadow space-y-6">
        <h2 class="text-2xl font-bold text-green-600">Form Barang Masuk</h2>
        <form action="{{ route('stok-masuk.store') }}" method="POST">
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
                <label class="block font-semibold">Jumlah Masuk</label>
                <input type="number" name="jumlah" min="1" class="w-full border rounded p-2" required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold">Supplier</label>
                <select name="supplier_id" class="w-full border rounded p-2" required>
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block font-semibold">Keterangan (opsional)</label>
                <textarea name="keterangan" class="w-full border rounded p-2"></textarea>
            </div>

            <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Simpan Barang Masuk
            </button>
        </form>
    </div>
@endsection
