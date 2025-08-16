@extends('layout.app')

@section('content')
    <div class="max-w-xl mx-auto p-6 bg-white rounded shadow">
        <h1 class="text-xl font-bold mb-4">Edit Atribut Produk</h1>

        <form action="{{ route('admin.atribut.update', $atribut->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="produk_id" class="block font-semibold">Produk</label>
                <select name="produk_id" id="produk_id" class="w-full border rounded p-2">
                    @foreach ($produk as $item)
                        <option value="{{ $item->id }}" {{ $atribut->produk_id == $item->id ? 'selected' : '' }}>
                            {{ $item->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block font-semibold">Warna</label>
                <input type="text" name="warna" class="w-full border rounded p-2" value="{{ $atribut->warna }}" />
            </div>

            <div class="mb-4">
                <label class="block font-semibold">Ukuran</label>
                <input type="text" name="ukuran" class="w-full border rounded p-2" value="{{ $atribut->ukuran }}" />
            </div>

            <div class="mb-4">
                <label class="block font-semibold">Berat</label>
                <input type="text" name="berat" class="w-full border rounded p-2" value="{{ $atribut->berat }}" />
            </div>

            <div class="mb-4">
                <label class="block font-semibold">Material</label>
                <input type="text" name="material" class="w-full border rounded p-2" value="{{ $atribut->material }}" />
            </div>

            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">Perbarui</button>
            <a href="{{ route('admin.atribut.index') }}" class="text-gray-600 hover:text-gray-800 text-sm">Kembali</a>
        </form>
    </div>
@endsection
