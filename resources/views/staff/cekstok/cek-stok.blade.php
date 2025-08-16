@extends('layout.app')

@section('content')
<div class="p-6 space-y-6">
    <h1 class="text-2xl font-bold text-gray-800">🔍 Cek Ketersediaan Stok</h1>

    <form action="{{ route('staff.cek-stok.cari') }}" method="GET" class="flex space-x-2">
        <input type="text" name="keyword" class="border rounded px-3 py-2 w-full" placeholder="Masukkan nama produk..." value="{{ request('keyword') }}">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Cari
        </button>
    </form>

    @if($keyword)
        <p class="text-sm text-gray-600 mt-2">Menampilkan hasil untuk: <strong>{{ $keyword }}</strong></p>
    @endif

    @if($produks->isEmpty())
        <p class="text-gray-500 mt-4">Produk tidak ditemukan.</p>
    @else
        <div class="overflow-x-auto mt-6 bg-white">
            <table class="w-full table-auto text-sm border rounded">
                <thead class="bg-green-300 text-gray-700">
                    <tr>
                        <th class="px-4 py-2 text-left">Nama Produk</th>
                        <th class="px-4 py-2 text-center">Stok Tersedia</th>
                        <th class="px-4 py-2 text-center">Stok Minimum</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($produks as $produk)
                        <tr>
                            <td class="px-4 py-2">{{ $produk->nama }}</td>
                            <td class="px-4 py-2 text-center">{{ $produk->realstok }}</td>
                            <td class="px-4 py-2 text-center">{{ $produk->stok }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
