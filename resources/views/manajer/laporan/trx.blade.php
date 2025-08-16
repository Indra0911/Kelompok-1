@extends('layout.app')

@section('content')

<div class="container my-4">
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body">
            <h1 class="text-2xl font-bold text-gray-800 mb-4">📑 Laporan Stok Barang</h1>

            <p><strong>Periode:</strong> {{ $tanggal_mulai }} s/d {{ $tanggal_selesai }}</p>

            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <table class="w-full border border-gray-300 rounded-lg text-sm border-collapse">
                    <thead class="bg-green-500 text-white text-xs uppercase tracking-wider">
                        <tr class="text-center">
                            <th class="border border-gray-300 px-2 py-2">No</th>
                            <th class="border border-gray-300 px-2 py-2">Tanggal</th>
                            <th class="border border-gray-300 px-2 py-2">Produk</th>
                            <th class="border border-gray-300 px-2 py-2">Jenis</th>
                            <th class="border border-gray-300 px-2 py-2">Jumlah</th>
                            <th class="border border-gray-300 px-2 py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transaksi as $i => $trx)
                            <tr class="hover:bg-gray-50">
                                <td class="text-center border border-gray-300 px-2 py-2">{{ $i + 1 }}</td>
                                <td class="border border-gray-300 px-2 py-2">
                                    {{ $trx->tanggal_transaksi ? \Carbon\Carbon::parse($trx->tanggal_transaksi)->format('d-m-Y') : '-' }}
                                </td>
                                <td class="border border-gray-300 px-2 py-2">{{ $trx->produk->nama ?? '-' }}</td>
                                <td class="text-center border border-gray-300 px-2 py-2">{{ ucfirst($trx->jenis_transaksi) }}</td>
                                <td class="text-center border border-gray-300 px-2 py-2">{{ $trx->jumlah }}</td>
                                <td class="text-center border border-gray-300 px-2 py-2">
                                    <span class="badge
                                        @if($trx->status == 'Disetujui') bg-success
                                        @elseif($trx->status == 'Pending') bg-warning
                                        @elseif($trx->status == 'Ditolak') bg-danger
                                        @else bg-secondary
                                        @endif">
                                        {{ $trx->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-gray-500 italic border border-gray-300 px-2 py-2">
                                    Tidak ada data transaksi
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

@endsection
