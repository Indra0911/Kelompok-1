@extends('layout.app')
@section('content')
    <div class="p-4 bg-white rounded-md shadow-md">
        <h2 class="text-lg font-bold mb-3">📋 Laporan Stok Barang</h2>
        <table class="w-full border border-gray-300 text-sm">
            <thead class="bg-gray-100 text-left">
                <tr>
                    <th class="p-2">No</th>
                    <th class="p-2">Nama Produk</th>
                    <th class="p-2">Kategori</th>
                    <th class="p-2">Supplier</th>
                    <th class="p-2">Stok Awal</th>
                    <th class="p-2">Barang Masuk</th>
                    <th class="p-2">Barang Keluar</th>
                    <th class="p-2">Stok Akhir</th>
                </tr>
            </thead>
            <tbody class="bg-white">
                <tr class="border-t">
                    <td class="p-2">1</td>
                    <td class="p-2">Laptop ASUS</td>
                    <td class="p-2">Elektronik</td>
                    <td class="p-2">PT. Teknologi Jaya</td>
                    <td class="p-2">50</td>
                    <td class="p-2">20</td>
                    <td class="p-2">10</td>
                    <td class="p-2">60</td>
                </tr>
                <tr class="border-t">
                    <td class="p-2">2</td>
                    <td class="p-2">Hand Sanitizer</td>
                    <td class="p-2">Kesehatan</td>
                    <td class="p-2">CV. Sehat Selalu</td>
                    <td class="p-2">100</td>
                    <td class="p-2">50</td>
                    <td class="p-2">80</td>
                    <td class="p-2">70</td>
                </tr>
                <tr class="border-t">
                    <td class="p-2">3</td>
                    <td class="p-2">Kertas A4</td>
                    <td class="p-2">ATK</td>
                    <td class="p-2">Toko ATK Murah</td>
                    <td class="p-2">200</td>
                    <td class="p-2">100</td>
                    <td class="p-2">120</td>
                    <td class="p-2">180</td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection
