@extends('layout.app')

@section('content')
    <div class="max-w-7xl mx-auto p-6 bg-white rounded shadow">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">Riwayat Transaksi Stok</h1>

        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-300 rounded">
                <thead class="bg-gray-100 text-left text-gray-700">
                    <tr>
                        <th class="p-3 border">#</th>
                        <th class="p-3 border">Tanggal</th>
                        <th class="p-3 border">Produk</th>
                        <th class="p-3 border">Jumlah</th>
                        <th class="p-3 border">Jenis</th>
                        <th class="p-3 border">Tujuan/Sumber</th>
                        <th class="p-3 border">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="text-gray-800">
                    @forelse($transaksis as $transaksi)
                        <tr class="hover:bg-gray-50">
                            <td class="p-3 border">{{ $loop->iteration }}</td>
                            <td class="p-3 border">{{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d-m-Y') }}</td>
                            <td class="p-3 border">{{ $transaksi->produk->nama }}</td>
                            <td class="p-3 border">{{ $transaksi->jumlah }}</td>
                            <td class="p-3 border">
                                <span
                                    class="px-2 py-1 text-sm rounded
                            {{ $transaksi->jenis == 'masuk' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ ucfirst($transaksi->jenis) }}
                                </span>
                            </td>
                            <td class="p-3 border">{{ $transaksi->tujuan ?? '-' }}</td>
                            <td class="p-3 border">{{ $transaksi->keterangan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-3 border text-center text-gray-500">Belum ada transaksi stok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
