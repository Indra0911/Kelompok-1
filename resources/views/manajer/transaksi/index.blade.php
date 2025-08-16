@extends('layout.app')

@section('content')

    <div class="p-6 space-y-6 max-w-7xl mx-auto">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-800">📄 Riwayat Transaksi Stok</h1>
            {{--
        @php
            $PendingCount = \App\Models\Transaksi::where('status', 'Pending')->count();
        @endphp
        --}}
            {{--
        <a href="{{ route('manajer.transaksi.konfirmasi') }}" class="flex items-center justify-between px-4 py-2 hover:bg-gray-400 rounded">
            <div class="flex items-center gap-2">
                <i data-feather="inbox" class="w-5 h-5"></i>
                <span>Transaksi</span>
            </div>
            <div class="flex justify-between items-center mb-4">
                <a href="{{ route('manajer.transaksi.create') }}"
                   class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-800 transition">
                    + Tambah Transaksi
                </a>
            </div>
        </a>
        --}}


        </div>

        {{-- Notifikasi sukses --}}
        @if (session('success'))
            <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded shadow text-sm">
                {{ session('success') }}
            </div>
        @endif
        <br>

        {{-- Notifikasi Stok Minimum --}}
        @php
            $stokRendah = $produk->filter(fn($pr) => $pr->realstok < $pr->stok);
        @endphp

        @if ($stokRendah->count() > 0)
            <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded shadow text-sm">
                ⚠️ Beberapa produk memiliki stok di bawah minimum:
                <ul class="list-disc pl-5 mt-2">
                    @foreach ($stokRendah as $item)
                        <li><strong>{{ $item->nama }}</strong> (Stok saat ini: {{ $item->realstok }}, Minimum:
                            {{ $item->stok }})</li>
                    @endforeach
                </ul>
            </div>
            <br>
        @endif

        <div class="flex justify-between items-center mb-4">
            <a href="{{ route('manajer.transaksi.create') }}"
                class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-800 transition">
                + Tambah Transaksi
            </a>
        </div>


        {{-- Tabel Riwayat --}}
        <div class="bg-white shadow-md rounded-lg overflow-x-auto">
            <table class="min-w-full table-auto text-sm text-gray-700">
                <thead class="bg-green-500 text-white text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                        <th class="px-4 py-3 text-left">Produk</th>
                        <th class="px-4 py-3 text-left">Jenis</th>
                        <th class="px-4 py-3 text-left">Jumlah</th>
                        <th class="px-4 py-3 text-left">Harga Satuan</th> {{-- ✅ baru --}}
                        <th class="px-4 py-3 text-left">Total</th> {{-- ✅ baru --}}
                        <th class="px-4 py-3 text-left">Supplier</th>
                        <th class="px-4 py-3 text-left">Tujuan</th>
                        <th class="px-4 py-3 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($transaksi as $trx)
                        <tr class="hover:bg-gray-50 transition-all">
                            <td class="px-4 py-2">{{ $loop->iteration }}</td>
                            <td class="px-4 py-2">{{ \Carbon\Carbon::parse($trx->tanggal_transaksi)->format('d-m-Y') }}</td>
                            <td class="px-4 py-2">{{ $trx->produk->nama ?? '-' }}</td>
                            <td class="px-4 py-2">
                                <span
                                    class="inline-block px-2 py-1 text-xs font-semibold text-white rounded
                                    {{ $trx->jenis_transaksi === 'masuk' ? 'bg-green-500' : 'bg-red-500' }}">
                                    {{ ucfirst($trx->jenis_transaksi) }}
                                </span>
                            </td>
                            <td class="px-4 py-2">{{ $trx->jumlah }}</td>

                            {{-- ✅ Harga satuan --}}
                            <td class="px-4 py-2">
                                {{ number_format($trx->harga_satuan, 0, ',', '.') }}
                            </td>

                            {{-- ✅ Total --}}
                            <td class="px-4 py-2">
                                {{ number_format($trx->total, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-2">
                                {{ $trx->jenis_transaksi === 'masuk' ? $trx->supplier->nama ?? '-' : '-' }}
                            </td>
                            <td class="px-4 py-2">
                                {{ $trx->jenis_transaksi === 'keluar' ? $trx->tujuan ?? '-' : '-' }}
                            </td>
                            <td class="px-4 py-2">
                                @php
                                    $statusColor = match ($trx->status) {
                                        'Pending' => 'bg-yellow-100 text-yellow-800',
                                        'Diterima' => 'bg-green-100 text-green-800',
                                        'Ditolak' => 'bg-red-100 text-red-800',
                                        'Dikeluarkan' => 'bg-blue-100 text-blue-800',
                                        'Dikirim' => 'bg-purple-100 text-blue-800',
                                        default => 'bg-gray-100 text-gray-800',
                                    };
                                @endphp
                                <span class="px-2 py-1 rounded text-xs font-semibold {{ $statusColor }}">
                                    {{ $trx->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center py-6 text-gray-500 italic">
                                Belum ada data transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
