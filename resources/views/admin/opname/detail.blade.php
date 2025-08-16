@extends('layout.app')

@section('content')
    <div class="p-6 bg-white rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-4">📄 Detail Stok Opname</h1>

        <table class="w-full border text-sm">
            <tr>
                <th class="p-2 border bg-gray-100 w-40">Kode Opname</th>
                <td class="p-2 border">{{ $opname->kode_opname }}</td>
            </tr>
            <tr>
                <th class="p-2 border bg-gray-100">Tanggal Dibuat</th>
                <td class="p-2 border">{{ \Carbon\Carbon::parse($opname->tanggal_dibuat)->format('d-m-Y') }}</td>
            </tr>
            <tr>
                <th class="p-2 border bg-gray-100">Produk</th>
                <td class="p-2 border">{{ $opname->produk->nama ?? '-' }}</td>
            </tr>
            <tr>
                <th class="p-2 border bg-gray-100">Stok Sistem</th>
                <td class="p-2 border">{{ $opname->stok_sistem }}</td>
            </tr>
            <tr>
                <th class="p-2 border bg-gray-100">Stok Fisik</th>
                <td class="p-2 border">{{ $opname->stok_fisik }}</td>
            </tr>
            <tr>
                <th class="p-2 border bg-gray-100">Selisih</th>
                <td class="p-2 border {{ $opname->selisih > 0 ? 'text-green-500' : ($opname->selisih < 0 ? 'text-red-500' : 'text-gray-500') }}">
                    {{ $opname->selisih > 0 ? '+' : '' }}{{ $opname->selisih }}
                </td>

            </tr>
            <tr>
                <th class="p-2 border bg-gray-100">Petugas</th>
                <td class="p-2 border">{{ $opname->petugas->name ?? '-' }}</td>
            </tr>
            <tr>
                <th class="p-2 border bg-gray-100">Keterangan</th>
                <td class="p-2 border">{{ $opname->keterangan ?? '-' }}</td>
            </tr>
            <tr>
                <th class="p-2 border bg-gray-100">Status</th>
                <td class="p-2 border">{{ ucfirst($opname->status) }}</td>
            </tr>
        </table>

        <div class="mt-4">
            <a href="{{ route('admin.opname.index') }}"
                class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Kembali</a>
        </div>
    </div>
@endsection
