@extends('layout.app')

@section('content')
    <div class="p-6 bg-white rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4">📜 Riwayat Transaksi</h2>
        <table class="min-w-full text-sm text-left border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2">Tanggal</th>
                    <th class="px-4 py-2">Produk</th>
                    <th class="px-4 py-2">Jenis</th>
                    <th class="px-4 py-2">Jumlah</th>
                    <th class="px-4 py-2">Pengguna</th>
                    <th class="px-4 py-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($riwayat as $r)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $r->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-2">{{ $r->produk->nama }}</td>

                        {{-- Jenis transaksi --}}
                        <td class="px-4 py-2">
                            @if ($r->jenis_transaksi === 'masuk')
                                <span
                                    class="px-2 py-1 rounded text-xs font-semibold bg-green-100 text-green-800">Masuk</span>
                            @else
                                <span class="px-2 py-1 rounded text-xs font-semibold bg-red-100 text-red-800">Keluar</span>
                            @endif
                        </td>

                        <td class="px-4 py-2">{{ $r->jumlah }}</td>
                        <td class="px-4 py-2">{{ $r->user->name }}</td>

                        @php
                        $status = strtolower($r->status);
                    @endphp
                    <td class="px-4 py-2">
                        @if($status == 'pending')
                            <span class="px-2 py-1 rounded text-xs font-semibold bg-yellow-100 text-yellow-800">{{ ucfirst($r->status) }}</span>
                        @elseif($status == 'disetujui')
                            <span class="px-2 py-1 rounded text-xs font-semibold bg-blue-100 text-blue-800">{{ ucfirst($r->status) }}</span>
                        @elseif($status == 'ditolak')
                            <span class="px-2 py-1 rounded text-xs font-semibold bg-red-100 text-red-800">{{ ucfirst($r->status) }}</span>
                        @elseif($status == 'dikeluarkan')
                            <span class="px-2 py-1 rounded text-xs font-semibold bg-purple-100 text-purple-800">{{ ucfirst($r->status) }}</span>
                        @elseif($status == 'dikirim')
                            <span class="px-2 py-1 rounded text-xs font-semibold bg-green-100 text-green-800">{{ ucfirst($r->status) }}</span>
                        @else
                            <span class="px-2 py-1 rounded text-xs font-semibold bg-gray-100 text-gray-800">{{ ucfirst($r->status) }}</span>
                        @endif
                    </td>

                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
