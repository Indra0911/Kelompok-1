@extends('layout.app')

@section('content')
    <div class="space-y-12 max-w-7xl mx-auto px-4">


        {{-- === TRANSAKSI MASUK === --}}
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-blue-600 flex items-center gap-2">
                    📥 Konfirmasi Transaksi Masuk
                </h1>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border border-gray-200 text-sm text-gray-700">
                    <thead>
                        <tr class="bg-gray-50 text-left">
                            <th class="px-4 py-3 border">No</th>
                            <th class="px-4 py-3 border">Tanggal</th>
                            <th class="px-4 py-3 border">Produk</th>
                            <th class="px-4 py-3 border">Jumlah</th>
                            <th class="px-4 py-3 border">Supplier</th>
                            <th class="px-4 py-3 border">Status</th>
                            <th class="px-4 py-3 border">Keterangan</th>
                            <th class="px-4 py-3 border">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $noMasuk = 1; @endphp
                        @forelse($transaksi->where('jenis_transaksi', 'masuk') as $trx)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-2 border">{{ $noMasuk++ }}</td>
                                <td class="px-4 py-2 border">
                                    {{ \Carbon\Carbon::parse($trx->tanggal_transaksi)->format('d-m-Y') }}</td>
                                <td class="px-4 py-2 border">{{ $trx->produk->nama ?? '-' }}</td>
                                <td class="px-4 py-2 border">{{ $trx->jumlah }}</td>
                                <td class="px-4 py-2 border">{{ $trx->supplier->nama ?? '-' }}</td>
                                <td class="px-4 py-2 border">
                                    @php
                                        $statusColors = [
                                            'Pending' => 'bg-yellow-100 text-yellow-800',
                                            'Disetujui' => 'bg-green-100 text-green-800',
                                            'Ditolak' => 'bg-red-100 text-red-800',
                                            'Dikeluarkan' => 'bg-blue-100 text-blue-800',
                                            'Dikirim' => 'bg-purple-100 text-purple-800',
                                        ];
                                    @endphp
                                    <span
                                        class="px-2 py-1 rounded {{ $statusColors[$trx->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($trx->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 border">{{ $trx->keterangan ?? '-' }}</td>
                                <td class="px-4 py-2 border">
                                    @if (strtolower(trim($trx->status)) == 'pending')
                                    <div class="flex flex-col sm:flex-row gap-2">
                                        <form action="{{ route('staff.transaksi.updateStatus', $trx->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="Disetujui">
                                            <button type="submit"
                                                class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-xs w-full sm:w-auto">
                                                ✅ Setujui
                                            </button>
                                        </form>

                                        <form action="{{ route('staff.transaksi.updateStatus', $trx->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="Ditolak">
                                            <button type="submit"
                                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs w-full sm:w-auto">
                                                ❌ Tolak
                                            </button>
                                        </form>
                                    </div>
                                    @else
                                        <span class="text-gray-400">Sudah Dikonfirmasi</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-gray-500 italic">
                                    Tidak ada transaksi masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

<br>

        {{-- === TRANSAKSI KELUAR === --}}
        <div class="bg-white rounded-xl shadow p-6">
            <h1 class="text-2xl font-bold mb-6 text-red-500 flex items-center gap-2">
                📤 Konfirmasi Transaksi Keluar
            </h1>

            <div class="overflow-x-auto">
                <table class="w-full border border-gray-200 text-sm text-gray-700">
                    <thead>
                        <tr class="bg-gray-50 text-left">
                            <th class="px-4 py-3 border">No</th>
                            <th class="px-4 py-3 border">Tanggal</th>
                            <th class="px-4 py-3 border">Produk</th>
                            <th class="px-4 py-3 border">Jumlah</th>
                            <th class="px-4 py-3 border">Tujuan</th>
                            <th class="px-4 py-3 border">Status</th>
                            <th class="px-4 py-3 border">Keterangan</th>
                            <th class="px-4 py-3 border">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $noKeluar = 1; @endphp
                        @forelse($transaksi->where('jenis_transaksi', 'keluar') as $trx)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-2 border">{{ $noKeluar++ }}</td>
                                <td class="px-4 py-2 border">
                                    {{ \Carbon\Carbon::parse($trx->tanggal_transaksi)->format('d-m-Y') }}</td>
                                <td class="px-4 py-2 border">{{ $trx->produk->nama ?? '-' }}</td>
                                <td class="px-4 py-2 border">{{ $trx->jumlah }}</td>
                                <td class="px-4 py-2 border">{{ $trx->tujuan ?? '-' }}</td>
                                <td class="px-4 py-2 border">
                                    <span
                                        class="px-2 py-1 rounded {{ $statusColors[$trx->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ ucfirst($trx->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 border">{{ $trx->keterangan ?? '-' }}</td>
                                <td class="px-4 py-2 border space-x-2">
                                    @if (strtolower(trim($trx->status)) == 'pending')
                                    <div class="flex flex-col sm:flex-row gap-2">
                                        <form action="{{ route('staff.transaksi.updateStatus', $trx->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="Disetujui">
                                            <button type="submit"
                                                class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-xs w-full sm:w-auto">
                                                ✅ Setujui
                                            </button>
                                        </form>

                                        <form action="{{ route('staff.transaksi.updateStatus', $trx->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="Ditolak">
                                            <button type="submit"
                                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs w-full sm:w-auto">
                                                ❌ Tolak
                                            </button>
                                        </form>
                                    </div>

                                    @else
                                        <span class="text-gray-400">Sudah Dikonfirmasi</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-gray-500 italic">
                                    Tidak ada transaksi keluar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>



@endsection
