@extends('layout.app')

@section('content')
    <div class="p-6 bg-white rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-6">📊 Riwayat Stok Opname</h1>

        {{-- Filter --}}
        <form method="GET" class="mb-4 grid grid-cols-4 gap-4">
            <div>
                <label>Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}"
                    class="border rounded w-full p-2">
            </div>
            <div>
                <label>Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}"
                    class="border rounded w-full p-2">
            </div>
            <div>
                <label>Status</label>
                <select name="status" class="border rounded w-full p-2">
                    <option value="">Semua</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <div>
                <label>Produk</label>
                <select name="produk_id" class="border rounded w-full p-2">
                    <option value="">Semua Produk</option>
                    @foreach ($produkList as $produk)
                        <option value="{{ $produk->id }}" {{ request('produk_id') == $produk->id ? 'selected' : '' }}>
                            {{ $produk->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-span-4 flex justify-end">
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">Filter</button>
            </div>
        </form>

        {{-- Tabel --}}
        <div class="overflow-x-auto">
            <table class="w-full border border-gray-200 text-sm">
                <thead>
                    <tr class="bg-green-600 text-white">
                        <th class="p-2 border">NO</th>
                        <th class="p-2 border">NAMA PRODUK</th>
                        <th class="p-2 border">JUMLAH OPNAME</th>
                        <th class="p-2 border">PERUBAHAN TERAKHIR</th>
                        <th class="p-2 border">STATUS</th>
                        <th class="p-2 border">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($riwayat as $index => $item)
                        <tr>
                            <td class="p-2 border text-center">{{ $index + 1 }}</td>
                            <td class="p-2 border">{{ $item->produk->nama ?? '-' }}</td>
                            <td class="p-2 border">
                                {{ $item->stok_sistem }} → {{ $item->stok_fisik }}
                            </td>
                            @php
                                $selisih = $item->stok_fisik - $item->stok_sistem;
                            @endphp
                            <td
                                class="p-2 border
                            {{ $selisih > 0 ? 'text-green-500' : ($selisih < 0 ? 'text-red-500' : 'text-gray-500') }}">
                                {{ $selisih > 0 ? '+' : '' }}{{ $selisih }} unit pada
                                {{ \Carbon\Carbon::parse($item->perubahan_terakhir)->format('d M Y') }}
                            </td>

                            {{-- Status --}}
                            <td class="p-2 border text-center">
                                @php
                                    $statusClass = match($item->status) {
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'disetujui' => 'bg-green-100 text-green-800',
                                        'ditolak' => 'bg-red-100 text-red-800',
                                        'selesai' => 'bg-blue-100 text-blue-800',
                                        default => 'bg-gray-100 text-gray-800'
                                    };
                                @endphp
                                <span class="px-2 py-1 rounded text-xs font-semibold {{ $statusClass }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>

                            <td class="p-2 border text-center">
                                <a href="{{ route('admin.opname.detail', $item->id) }}"
                                    class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                    @if ($riwayat->isEmpty())
                        <tr>
                            <td colspan="5" class="p-4 text-center text-gray-500">Tidak ada data</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection
