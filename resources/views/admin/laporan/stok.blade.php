@extends('layout.app')

@section('content')
<div class="p-6 space-y-6">
    <h1 class="text-2xl font-bold">📊 Laporan Stok</h1>

    <form method="GET" class="flex flex-col md:flex-row md:flex-wrap gap-4 items-start md:items-end">
        <div class="flex-1 min-w-[150px]">
            <label class="block text-sm font-medium mb-1">Periode Mulai</label>
            <input type="date" name="periode_mulai" class="border p-2 rounded w-full">
        </div>
        <div class="flex-1 min-w-[150px]">
            <label class="block text-sm font-medium mb-1">Periode Selesai</label>
            <input type="date" name="periode_selesai" class="border p-2 rounded w-full">
        </div>
        <div class="flex-1 min-w-[150px]">
            <label class="block text-sm font-medium mb-1">Kategori</label>
            <select name="kategori_id" class="border p-2 rounded w-full">
                <option value="">Semua</option>
                @foreach($kategoriList as $kategori)
                    <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <button class="bg-green-500 hover:bg-green-800 text-white px-4 py-2 rounded w-full md:w-auto">Filter</button>
        </div>
    </form>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full border border-gray-200 rounded-lg text-sm min-w-[500px]">
            <thead class="bg-green-500 text-white text-xs uppercase tracking-wider text-left">
            <tr>
                <th class="p-2">Produk</th>
                <th class="p-2">Kategori</th>
                <th class="p-2">Stok</th>
                <th class="p-2">Update Terakhir</th>
            </tr>
            </thead>
            <tbody>
            @foreach($data as $produk)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-2">{{ $produk->nama }}</td>
                    <td class="p-2">{{ $produk->kategori->nama }}</td>
                    <td class="p-2">{{ $produk->stok }}</td>
                    <td class="p-2">{{ $produk->updated_at->format('d-m-Y') }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
