@extends('layout.app')

@section('content')
    <div class="max-w-3xl mx-auto p-6 bg-white rounded shadow space-y-6">
        <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            <i data-feather="plus-circle" class="w-6 h-6 text-green-600"></i>
            Tambah Produk
        </h1>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-300 text-red-800 text-sm px-4 py-3 rounded shadow">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                <input type="text" name="nama"
                class="w-full border rounded px-3 py-2 focus:border-green-500 focus:ring focus:ring-green-400 focus:ring-opacity-50"
                required>

            </div>

            <div>
                <label for="sku" class="block font-medium text-sm text-gray-700">SKU</label>
                <input type="text" name="sku" id="sku" class="w-full border rounded px-3 py-2 focus:border-green-500 focus:ring focus:ring-green-400 focus:ring-opacity-50"
                required value="{{ old('sku') }}">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="kategori_id"
                    class="w-full border rounded px-3 py-2 focus:border-green-500 focus:ring focus:ring-green-400 focus:ring-opacity-50"
                    required>
                        <option disabled selected>Pilih Kategori</option>
                        @foreach ($kategori as $k)
                            <option value="{{ $k->id }}">{{ $k->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="supplier_id" class="block font-medium text-sm text-gray-700 mb-1">Supplier</label>
                    <select name="supplier_id"  class="w-full border rounded px-3 py-2 focus:border-green-500 focus:ring focus:ring-green-400 focus:ring-opacity-50"
                    required>
                        <option value="">-- Pilih Supplier --</option>
                        @foreach ($supplier as $sp)
                            <option value="{{ $sp->id }}" {{ old('supplier_id') == $sp->id ? 'selected' : '' }}>
                                {{ $sp->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Beli</label>
                    <input type="number" name="harga_beli"
                    class="w-full border rounded px-3 py-2 focus:border-green-500 focus:ring focus:ring-green-400 focus:ring-opacity-50"
                    required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Jual</label>
                    <input type="number" name="harga_jual"
                    class="w-full border rounded px-3 py-2 focus:border-green-500 focus:ring focus:ring-green-400 focus:ring-opacity-50"
                    required>
                </div>
            </div>

            <div class="mb-4">
                <label for="realstok" class="block text-sm font-medium text-gray-700">Stok Saat In</label>
                <input type="number" name="realstok" id="realstok"
                class="w-full border rounded px-3 py-2 focus:border-green-500 focus:ring focus:ring-green-400 focus:ring-opacity-50"
                required value="{{ old('realstok', 0) }}"
                    min="0" required>
            </div>


            <div>
                <label for="stok" class="block font-medium text-sm text-gray-700">Stok Minimum</label>
                <input type="number" name="stok" id="stok" class="w-full border rounded px-3 py-2 focus:border-green-500 focus:ring focus:ring-green-400 focus:ring-opacity-50"
                required value="{{ old('stok') }}">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="4"
                class="w-full border rounded px-3 py-2 focus:border-green-500 focus:ring focus:ring-green-400 focus:ring-opacity-50"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Gambar</label>
                <input type="file" name="image" class="w-full text-sm text-gray-600 rounded-lg ">
            </div>

            <div class="pt-4 flex justify-between items-center">
                <button type="submit"
                    class="bg-green-500 hover:bg-green-800 text-white font-semibold px-6 py-2 rounded shadow">
                    Simpan
                </button>
                <a href="{{ route('admin.produk.index') }}" class="text-gray-600 hover:text-gray-800 text-sm">Kembali</a>
            </div>
        </form>
    </div>
@endsection
