@extends('layout.app')

@section('content')
    <div class="p-6 space-y-6">
        <h1 class="text-2xl font-bold text-gray-800">📄 Detail Stok Opname</h1>

        <div class="bg-white shadow-md rounded-lg p-4">
            <table class="table-auto w-full text-sm text-gray-700 border border-gray-300">
                <tbody>
                    <tr>
                        <td class="font-semibold border px-4 py-2 w-40">Kode Opname</td>
                        <td class="border px-4 py-2">{{ $opname->kode_opname }}</td>
                    </tr>
                    <tr>
                        <td class="font-semibold border px-4 py-2">Nama Produk</td>
                        <td class="border px-4 py-2">{{ $opname->produk->nama ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="font-semibold border px-4 py-2">Stok Sistem</td>
                        <td class="border px-4 py-2">{{ $opname->stok_sistem }}</td>
                    </tr>
                    <tr>
                        <td class="font-semibold border px-4 py-2">Stok Fisik</td>
                        <td class="border px-4 py-2">{{ $opname->stok_fisik }}</td>
                    </tr>
                    <tr>
                        <td class="font-semibold border px-4 py-2">Selisih</td>
                        <td class="border px-4 py-2">{{ $opname->selisih }}</td>
                    </tr>
                    <tr>
                        <td class="font-semibold border px-4 py-2">Petugas</td>
                        <td class="border px-4 py-2">{{ $opname->petugas->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="font-semibold border px-4 py-2">Keterangan</td>
                        <td class="border px-4 py-2">{{ $opname->keterangan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="font-semibold border px-4 py-2">Perubahan Terakhir</td>
                        <td class="border px-4 py-2">
                            @php
                                $selisih = $opname->stok_fisik - $opname->stok_sistem;
                                echo ($selisih >= 0 ? '+' : '') .
                                    $selisih .
                                    ' unit pada ' .
                                    $opname->updated_at->format('d M Y');
                            @endphp

                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <a href="{{ route('manajer.opname.index') }}"
            class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded inline-block mt-4">
            ← Kembali
        </a>
    </div>
@endsection
