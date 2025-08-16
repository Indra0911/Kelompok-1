@extends('layout.app')

@section('content')
    <div class="p-6 space-y-6">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <h1 class="text-2xl font-bold text-gray-800">📦 Laporan Stok Barang </h1>
            <a href="{{ route('admin.laporan.stok.pdf', request()->query()) }}"
                class="bg-red-500 hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded shadow transition">
                📄 Export PDF
            </a>
        </div>

        {{-- Filter --}}
        <form method="GET" action="{{ route('manajer.laporan.stokbarang') }}" class="bg-white p-4 rounded-lg shadow flex flex-wrap gap-4 items-end">
            {{-- Periode --}}
            <div>
                <label for="start_date" class="block text-sm font-medium text-gray-700">Dari Tanggal</label>
                <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}"
                    class="border rounded px-3 py-2 w-48 focus:outline-none focus:ring focus:border-green-400">
            </div>
            <div>
                <label for="end_date" class="block text-sm font-medium text-gray-700">Sampai Tanggal</label>
                <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}"
                    class="border rounded px-3 py-2 w-48 focus:outline-none focus:ring focus:border-green-400">
            </div>

            {{-- Kategori --}}
            <div>
                <label for="kategori_id" class="block text-sm font-medium text-gray-700">Kategori</label>
                <select name="kategori_id" id="kategori_id"
                    class="border rounded px-3 py-2 w-48 focus:outline-none focus:ring focus:border-green-400">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategori as $kat)
                        <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                            {{ $kat->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Tombol --}}
            <div>
                <button type="submit"
                    class="bg-green-500 hover:bg-green-700 text-white px-4 py-2 rounded shadow transition">
                    🔍 Filter
                </button>
                <a href="{{ route('manajer.laporan.stokbarang') }}"
                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded shadow transition">
                    ❌ Reset
                </a>
            </div>
        </form>

        {{-- Tabel --}}
        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full border border-gray-200 rounded-lg text-sm">
                <thead class="bg-green-500 text-white text-xs uppercase tracking-wider text-left">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">SKU</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Supplier</th>
                        <th class="px-4 py-3">Stok</th>
                        <th class="px-4 py-3">Stok Minimum</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produk as $pr)
                        <tr onclick="window.location='#'"
                            class="border-b hover:bg-gray-100 transition cursor-pointer">
                            <td class="px-4 py-3">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3 font-medium">{{ $pr->nama }}</td>
                            <td class="px-4 py-3">{{ $pr->sku }}</td>
                            <td class="px-4 py-3">{{ $pr->kategori?->nama ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $pr->supplier->nama ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $pr->realstok }}</td>
                            <td class="px-4 py-3">{{ $pr->stok }}</td>
                            <td class="px-4 py-3">
                                @if ($pr->realstok >= $pr->stok)
                                    <span
                                        class="px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded">Aman</span>
                                @else
                                    <span
                                        class="px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded">Kurang</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-gray-500">Belum ada data produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Pagination --}}
            @if (method_exists($produk, 'links'))
                <div class="px-4 py-3">
                    {{ $produk->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
