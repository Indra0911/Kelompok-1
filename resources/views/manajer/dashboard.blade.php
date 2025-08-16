@extends('layout.app')

@section('content')
<h2 class="text-2xl font-bold mb-6">Dashboard Manajer</h2>

{{-- Grafik Stok --}}

        <div class="bg-white shadow-md rounded-md p-4 mb-4">
    <h2 class="font-bold text-base mb-4 text-black-700 flex items-center">
        <i class="fa-solid fa-square-check text-gray-500 mr-2"></i> GRAFIK TRANSAKSI
    </h2>

    <!-- Filter Bulan -->
    <form method="GET" action="{{ route('manajer.dashboard') }}" class="flex flex-wrap gap-2 mb-4">
        <div>
            <label for="start_month" class="block text-sm font-semibold">Bulan Awal</label>
            <input type="month" name="start_month" id="start_month" value="{{ $startMonth }}"
                class="border rounded p-2">
        </div>
        <div>
            <label for="end_month" class="block text-sm font-semibold">Bulan Akhir</label>
            <input type="month" name="end_month" id="end_month" value="{{ $endMonth }}"
                class="border rounded p-2">
        </div>
        <div class="flex items-end">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                Filter
            </button>
        </div>
    </form>

    <!-- Chart -->
    <canvas id="grafikTransaksi" style="max-height: 400px;"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('grafikTransaksi').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($labels),
            datasets: [
                {
                    label: 'Masuk',
                    data: @json($grafikData['masuk']),
                    backgroundColor: 'rgba(75, 192, 192, 0.7)'
                },
                {
                    label: 'Keluar',
                    data: @json($grafikData['keluar']),
                    backgroundColor: 'rgba(255, 99, 132, 0.7)'
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Jumlah Transaksi'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Bulan'
                    }
                }
            }
        }
    });
</script>



{{-- Produk dengan Stok Rendah --}}
<div class="p-4 bg-white rounded-md shadow-md mb-3 overflow-x-auto">
    <h2 class="text-lg font-bold mb-3 text-black-400">⚠️ Produk dengan Stok Rendah</h2>

    @if($produkStokRendah->isEmpty())
        <div class="text-center text-gray-500 py-4">
            ✅ Semua stok aman, tidak ada produk di bawah stok minimum.
        </div>
    @else
        <table class="table-auto w-full text-sm border border-gray-300 border-collapse">
            <thead class="bg-red-400 text-white">
                <tr>
                    <th class="px-4 py-2 text-left border border-gray-700">Nama Produk</th>
                    <th class="px-4 py-2 text-left border border-gray-700">Stok Saat Ini</th>
                    <th class="px-4 py-2 text-left border border-gray-700">Stok Minimum</th>
                    <th class="px-4 py-2 text-left border border-gray-700">Kategori</th>
                </tr>
            </thead>
            <tbody>
                @foreach($produkStokRendah as $produk)
                    <tr class="{{ $produk->realstok <= $produk->stok ? 'bg-red-50' : '' }}">
                        <td class="px-4 py-2 border border-black-500">{{ $produk->nama }}</td>
                        <td class="px-4 py-2 border border-black-500 text-red-600 font-bold">{{ $produk->realstok }}</td>
                        <td class="px-4 py-2 border border-black-500">{{ $produk->stok }}</td>
                        <td class="px-4 py-2 border border-black-500">{{ $produk->kategori->nama ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>




    {{-- Statistik Mingguan --}}
   {{-- Statistik Transaksi Minggu Ini dengan Filter Bulan --}}
{{-- Statistik Harian --}}
{{-- Statistik Harian --}}
<div class="p-4 bg-white rounded-md shadow-md mb-4">
    <h2 class="text-lg font-bold mb-3">📊 Statistik Harian ({{ \Carbon\Carbon::today()->format('d M Y') }})</h2>
    <table class="table-auto w-full text-center border border-gray-300">
        <thead class="bg-green-400 text-white">
            <tr>
                <th class="px-4 py-2 border border-gray-300">Barang Masuk</th>
                <th class="px-4 py-2 border border-gray-300">Barang Keluar</th>
                <th class="px-4 py-2 border border-gray-300">Total Transaksi</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="px-4 py-2 border border-gray-300">{{ $statistikHarian['masuk'] }}</td>
                <td class="px-4 py-2 border border-gray-300">{{ $statistikHarian['keluar'] }}</td>
                <td class="px-4 py-2 border border-gray-300">{{ $statistikHarian['total_transaksi'] }}</td>
            </tr>
        </tbody>
    </table>
</div>


{{-- Statistik Mingguan --}}
<div class="p-4 bg-white rounded-md shadow-md mb-3 overflow-x-auto">
    <h2 class="text-lg font-bold mb-3 text-gray-700">📊 Statistik Mingguan</h2>
    <table class="table-auto w-full text-sm border border-gray-300 border-collapse">
        <thead class="bg-green-400 text-white">
            <tr>
                <th class="px-4 py-2 text-left border border-gray-700">Jenis</th>
                <th class="px-4 py-2 text-left border border-gray-700">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="px-4 py-2 border border-gray-300">Masuk</td>
                <td class="px-4 py-2 border border-gray-300">{{ $statistikMingguan['masuk'] ?? 0 }}</td>
            </tr>
            <tr>
                <td class="px-4 py-2 border border-gray-300">Keluar</td>
                <td class="px-4 py-2 border border-gray-300">{{ $statistikMingguan['keluar'] ?? 0 }}</td>
            </tr>
            <tr>
                <td class="px-4 py-2 border border-gray-300">Total Transaksi</td>
                <td class="px-4 py-2 border border-gray-300">{{ $statistikMingguan['total_transaksi'] ?? 0 }}</td>
            </tr>
        </tbody>
    </table>
</div>





@endsection
