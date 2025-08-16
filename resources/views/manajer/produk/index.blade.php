@extends('layout.app')

@section('content')
    <div class="p-6 space-y-6 max-w-7xl mx-auto">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">📦 Data Produk</h1>

        {{-- Form Filter --}}
        <form method="GET" action="{{ route('manajer.produk.index') }}" class="flex flex-wrap gap-2 mb-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Nama Produk..."
                class="border rounded p-2 w-64">

            <select name="kategori" class="border rounded p-2 w-64 focus:ring-2 focus:ring-green-500">
                <option value="">Semua Kategori</option>
                @foreach ($semuaKategori as $kategori)
                    <option value="{{ $kategori->id }}" {{ request('kategori') == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded shadow hover:bg-green-800">
                Cari
            </button>
        </form>

        {{-- Tabel Produk --}}
        <div class="bg-white rounded shadow overflow-x-auto">
            <table class="min-w-full text-sm text-left text-gray-700 table-auto">
                <thead class="bg-green-500 text-white text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Supplier</th>
                        <th class="px-4 py-3">Stok Saat ini</th>
                        <th class="px-4 py-3">Stok Minimum</th>
                        <th class="px-4 py-3">Gambar</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-700">
                    @forelse($produk as $pr)
                        <tr class="border-b hover:bg-gray-100 transition cursor-pointer"
                            onclick="window.location='{{ route('manajer.produk.show', $pr->id) }}'">
                            <td class="px-4 py-3">{{ $loop->iteration + ($produk->currentPage() - 1) * $produk->perPage() }}
                            </td>
                            <td class="px-4 py-3 font-medium">{{ $pr->nama }}</td>
                            <td class="px-4 py-3">{{ $pr->kategori?->nama ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $pr->supplier?->nama ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $pr->realstok }}</td>
                            <td class="px-4 py-3">{{ $pr->stok }}</td>
                            <td class="px-4 py-3">
                                @if ($pr->gambar)
                                    <img src="{{ asset('storage/' . $pr->gambar) }}" alt="gambar"
                                        class="h-14 w-14 object-cover rounded shadow-sm">
                                @else
                                    <span class="italic text-gray-400">Tidak ada</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-gray-500">Produk Tidak Ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $produk->withQueryString()->links() }}
        </div>
    </div>
@endsection
