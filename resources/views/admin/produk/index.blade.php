@extends('layout.app')

@section('content')
<div class="max-w-[70rem] mx-auto p-6 bg-white shadow rounded">

        <div class="flex justify-between items-center flex-wrap gap-4 mb-4">
            <h1 class="text-2xl font-bold text-gray-800">📦 Daftar Produk</h1>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.produk.create') }}"
                    class="bg-green-500 hover:bg-green-800 text-white text-sm font-medium px-4 py-2 rounded shadow transition">
                    + Tambah Produk
                </a>
                <a href="{{ route('pdf.form') }}"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                    🗂️ Import PDF
                </a>

                <a href="{{ route('admin.produk.export.pdf') }}"
                    class="bg-red-500 hover:bg-red-700 text-white text-sm font-medium px-4 py-2 rounded shadow transition">
                    📄 Export PDF
                </a>
            </div>
        </div>

        {{-- Form Filter --}}
        <form method="GET" action="{{ route('admin.produk.index') }}" class="flex flex-wrap gap-2 items-center mb-4">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari Nama Produk..."
                class="border rounded px-4 py-2 w-64 max-w-full focus:border-green-500 focus:ring focus:ring-green-400 focus:ring-opacity-50"">

            <select name="kategori" class="border rounded px-4 py-2 w-64 max-w-full focus:border-green-500 focus:ring focus:ring-green-400 focus:ring-opacity-50"">
                <option value="">Semua Kategori</option>
                @foreach ($kategori as $k)
                    <option value="{{ $k->id }}" {{ request('kategori') == $k->id ? 'selected' : '' }}>
                        {{ $k->nama }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded shadow hover:bg-green-800">
                Cari
            </button>
        </form>

        {{-- Alert sukses --}}
        @if (session('success'))
            <div class="bg-green-100 border border-green-300 text-green-800 text-sm px-4 py-3 rounded shadow mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- Tabel --}}
        <div class="bg-white rounded-lg shadow border border-gray-200 overflow-x-auto">
            <div class="min-w-full inline-block align-middle">
                <table class="text-sm min-w-[1000px]">
                    <thead class="bg-green-500 text-white text-xs uppercase tracking-wider text-left">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">SKU</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Supplier</th>
                        <th class="px-4 py-3">Stok Saat Ini</th>
                        <th class="px-4 py-3">Stok Minimum</th>
                        <th class="px-4 py-3">Harga Beli</th>
                        <th class="px-4 py-3">Harga Jual</th>
                        <th class="px-4 py-3">Deskripsi</th>
                        <th class="px-4 py-3">Gambar</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produk as $pr)
                        <tr class="border-b hover:bg-gray-100 transition">
                            <td class="px-4 py-3">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3 font-medium">{{ $pr->nama }}</td>
                            <td class="px-4 py-3">{{ $pr->sku }}</td>
                            <td class="px-4 py-3">{{ $pr->kategori?->nama ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $pr->supplier->nama ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $pr->realstok }}</td>
                            <td class="px-4 py-3">{{ $pr->stok }}</td>
                            <td class="px-4 py-3">Rp {{ number_format($pr->harga_beli, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">Rp {{ number_format($pr->harga_jual, 0, ',', '.') }}</td>

                            <td class="px-4 py-3">
                                {{ \Illuminate\Support\Str::limit(strip_tags($pr->deskripsi), 60, '...') }}</td>
                            <td class="px-4 py-3">
                                @if ($pr->gambar)
                                    <img src="{{ asset('storage/' . $pr->gambar) }}" alt="{{ $pr->nama }}"
                                        class="h-16 w-16 object-cover rounded">
                                @else
                                    <span class="text-gray-400 italic">Tidak ada</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex justify-center items-center gap-x-4">
                                    <a href="{{ route('admin.produk.edit', $pr->id) }}"
                                        class="group text-blue-600 hover:text-blue-400 transition duration-150"
                                        title="Edit">
                                        <i data-feather="edit" class="h-5 w-5 group-hover:scale-110"></i>
                                    </a>
                                    <form action="{{ route('admin.produk.destroy', $pr->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus produk ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus"
                                            class="group text-red-600 hover:text-red-400 transition duration-150">
                                            <i data-feather="trash-2" class="h-5 w-5 group-hover:scale-110"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center py-4 text-gray-500">Belum ada data produk.</td>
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
