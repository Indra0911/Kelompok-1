@extends('layout.app')

@section('content')
<div class="p-6 space-y-6">
    <h1 class="text-2xl font-bold">📑 Laporan Transaksi</h1>

    <form method="GET" class="flex flex-wrap gap-4 items-end bg-white p-4 rounded shadow">
        <div>
            <label>Periode Mulai</label>
            <input type="date" name="periode_mulai" value="{{ request('periode_mulai') }}" class="border p-2 rounded">
        </div>
        <div>
            <label>Periode Selesai</label>
            <input type="date" name="periode_selesai" value="{{ request('periode_selesai') }}" class="border p-2 rounded">
        </div>
        <div>
            <label>Jenis Transaksi</label>
            <select name="jenis" class="border p-2 rounded">
                <option value="">Semua</option>
                <option value="masuk" {{ request('jenis') == 'masuk' ? 'selected' : '' }}>Barang Masuk</option>
                <option value="keluar" {{ request('jenis') == 'keluar' ? 'selected' : '' }}>Barang Keluar</option>
            </select>
        </div>
        <button class="bg-green-500 text-white px-4 py-2 rounded">Filter</button>
    </form>

    <table class="w-full border mt-4 text-sm">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-2">Tanggal</th>
                <th class="p-2">Produk</th>
                <th class="p-2">Kategori</th>
                <th class="p-2">Jenis</th>
                <th class="p-2">Jumlah</th>
                <th class="p-2">Petugas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data['list'] as $t)
                <tr>
                    <td class="p-2">{{ \Carbon\Carbon::parse($t->tanggal_transaksi)->format('d-m-Y') }}</td>
                    <td class="p-2">{{ $t->produk->nama }}</td>
                    <td class="p-2">{{ $t->produk->kategori->nama }}</td>
                    <td class="p-2 capitalize">{{ $t->jenis_transaksi }}</td>
                    <td class="p-2">{{ $t->jumlah }}</td>
                    <td class="p-2">{{ $t->user->name }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-2 text-center text-gray-500">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Rekap Total transaksi --}}
<div class="p-6 space y-6">
    <h1></h1>
    <div class="bg-white rounded mt-4 shadow">
        <table class="border w-full">
            <th class="bg-green-400">
                <p><strong>Total Barang Masuk:</strong> {{ $data['totalMasuk'] }}</p>
            </th>
            <th class="bg-red-400">
                <p><strong>Total Barang Keluar:</strong> {{ $data['totalKeluar'] }}</p>
            </th>
        </table>
    </div>
</div>
@endsection
