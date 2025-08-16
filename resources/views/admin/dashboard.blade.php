@extends('layout.app')



@section('content')
    <div class="bg-white p-4 rounded-xl shadow mt-4">
        <div class="container mt-4">
            <style>
                h2 {
                    display: flex;
                    gap: 2px;
                    user-select: none;
                }

                h2 span {
                    display: inline-block;
                    cursor: pointer;
                }

                /* Animasi gelombang */
                .wave {
                    animation: wave 0.6s ease-out forwards;
                }

                @keyframes wave {
                    0%   { transform: translateY(0); }
                    30%  { transform: translateY(-8px); }
                    60%  { transform: translateY(4px); }
                    80%  { transform: translateY(-2px); }
                    100% { transform: translateY(0); }
                }
            </style>

            <h2 id="wave-text" class="text-2xl font-bold mb-6">
                <span>D</span>
                <span>a</span>
                <span>s</span>
                <span>h</span>
                <span>b</span>
                <span>o</span>
                <span>a</span>
                <span>r</span>
                <span>d</span>
                <span>&nbsp;</span>
                <span>A</span>
                <span>d</span>
                <span>m</span>
                <span>i</span>
                <span>n</span>
            </h2>

            <script>
                const letters = document.querySelectorAll('#wave-text span');

                letters.forEach((span, index) => {
                    span.addEventListener('click', () => {
                        letters.forEach((s, i) => {
                            s.classList.remove('wave'); // reset animasi
                            const delay = Math.abs(index - i) * 100; // delay per jarak huruf
                            setTimeout(() => {
                                s.classList.add('wave');
                                // hapus class setelah animasi selesai
                                setTimeout(() => s.classList.remove('wave'), 600);
                            }, delay);
                        });
                    });
                });
            </script>



            <!-- Filter Bulan -->

            <form method="GET" action="{{ route('admin.dashboard') }}" class="d-flex mb-3">
                <input type="month" name="bulan" class="form-control me-2 rounded-lg"
                    value="{{ request('bulan', date('Y-m')) }}">
                <button type="submit"
                    class="bg-blue-500 text-white px-4 py-2 rounded transition-all duration-200 ease-out
                    hover:bg-blue-800 hover:-translate-y-[2px] hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)]">
                    Filter
                </button>
                {{-- transition-all duration-200 ease-out
    hover:bg-gray-100 hover:-translate-y-[2px] hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)]"> --}}
            </form>

            {{-- Ringkasan --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <!-- Kartu Produk -->
                <a href="{{ route('admin.produk.index') }}" class="block">
                    <div
                        class="bg-blue-600 text-white rounded-lg shadow p-4 transition-all duration-200 ease-out
                          hover:bg-blue-800 hover:-translate-y-[2px] hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)] cursor-pointer">
                        <p class="text-sm">Jumlah Produk</p>
                        <h3 class="text-2xl font-semibold">
                            {{ isset($totalProduk) ? number_format($totalProduk) : '12' }}
                        </h3>
                    </div>
                </a>

                <!-- Kartu Transaksi Masuk -->
                <a href="{{ route('admin.stok.riwayat', ['jenis' => 'masuk']) }}" class="block">
                    <div
                        class="bg-green-600 text-white rounded-lg shadow p-4 transition-all duration-200 ease-out
                            hover:bg-green-700 hover:-translate-y-[2px] hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)] cursor-pointer">
                        <p class="text-sm">Transaksi Masuk</p>
                        <h3 class="text-2xl font-semibold">
                            {{ isset($totalMasuk) ? number_format($totalMasuk) : '12' }}
                        </h3>
                    </div>
                </a>

                <!-- Kartu Transaksi Keluar -->
                <a href="{{ route('admin.stok.riwayat', ['jenis' => 'keluar']) }}" class="block">
                    <div
                        class="bg-red-600 text-white rounded-lg shadow p-4 transition-all duration-200 ease-out
                           hover:bg-red-800 hover:-translate-y-[2px] hover:shadow-[2px_2px_5px_rgba(0,0,0,0.3),-2px_-2px_5px_rgba(255,255,255,0.5)] cursor-pointer">
                        <p class="text-sm">Transaksi Keluar</p>
                        <h3 class="text-2xl font-semibold">
                            {{ isset($totalKeluar) ? number_format($totalKeluar) : '12' }}
                        </h3>
                    </div>
                </a>

            </div>
        </div>
    </div>

    <div class="bg-white p-4 rounded-xl shadow mt-4">
    {{-- Grafik Stok --}}
    <!-- Tabel Filter & Chart -->
    <table class="min-w-full mt-4">

    <thead>
        <tr>
            <th colspan="4" class="text-left px-4 py-2 border-b font-semibold">
                📈 Grafik Stok Produk & Stok Masuk Keluar
            </th>
        </tr>
    </thead>
    <tbody>
        <!-- Filter -->
        <tr>
            <td class="px-4 py-2 align-top">
                <form method="GET" action="{{ route('admin.dashboard') }}"
                    class="flex flex-col sm:flex-row flex-wrap gap-4">

                    <!-- Filter Produk -->
                    <div>
                        <label for="produk_id" class="font-bold block">Filter Produk:</label>
                        <select name="produk_id" id="produk_id"
                            class="w-full border rounded px-3 py-2 focus:border-green-500 focus:ring focus:ring-green-400 focus:ring-opacity-50">
                            <option value="">Semua Produk</option>
                            @foreach ($produkList as $produk)
                                <option value="{{ $produk->id }}" {{ request('produk_id') == $produk->id ? 'selected' : '' }}>
                                    {{ $produk->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filter Stok -->
                    <div>
                        <label for="stok_filter" class="font-bold block">Filter Stok:</label>
                        <select name="stok_filter" id="stok_filter"
                            class="w-full border rounded px-3 py-2 focus:border-green-500 focus:ring focus:ring-green-400 focus:ring-opacity-50">
                            <option value="">Semua Stok</option>
                            <option value="available" {{ request('stok_filter') == 'available' ? 'selected' : '' }}>
                                Stok Saat Ini (Tersedia)
                            </option>
                            <option value="empty" {{ request('stok_filter') == 'empty' ? 'selected' : '' }}>
                                Stok Kosong
                            </option>
                        </select>
                    </div>

                    <!-- Tombol Filter -->
                    <div class="flex items-end">
                        <button type="submit"
                            class="bg-blue-500 text-white px-4 py-2 rounded transition-all duration-200 ease-out
                            hover:bg-blue-800 hover:-translate-y-[2px] hover:shadow-lg">
                            Filter
                        </button>
                    </div>

                </form>
            </td>
        </tr>

        <!-- Grafik -->
        <tr>
            <td class="px-4 py-2 border border-gray-300 rounded" colspan="4">
                <canvas id="produkChart" height="120"></canvas>
            </td>
        </tr>
    </tbody>
</table>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    var ctx = document.getElementById('produkChart').getContext('2d');

    var produkChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json(array_merge([''], $labels, [''])),
            datasets: [
                {
                    label: 'Produk Masuk',
                    data: @json(array_merge([''], $grafikMasuk, [''])),
                    borderColor: 'rgba(54, 162, 235, 1)',
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    fill: false,
                    tension: 0.3,
                    borderWidth: 2,
                    pointBackgroundColor: 'rgba(54, 162, 235, 1)',
                    spanGaps: true
                },
                {
                    label: 'Produk Keluar',
                    data: @json(array_merge([''], $grafikKeluar, [''])),
                    borderColor: 'rgba(255, 99, 132, 1)',
                    backgroundColor: 'rgba(255, 99, 132, 0.2)',
                    fill: false,
                    tension: 0.3,
                    borderWidth: 2,
                    pointBackgroundColor: 'rgba(255, 99, 132, 1)',
                    spanGaps: true
                },
                {
                    label: 'Stok Terbaru',
                    data: @json(array_merge([''], $grafikStok, [''])),
                    borderColor: 'rgba(255, 206, 86, 1)',
                    backgroundColor: 'rgba(255, 206, 86, 0.2)',
                    fill: false,
                    tension: 0.3,
                    borderWidth: 2,
                    pointBackgroundColor: 'rgba(255, 206, 86, 1)',
                    spanGaps: true
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                title: { display: true, text: 'Grafik Produk Masuk, Keluar & Stok' }
            },
            scales: {
                x: {
                    offset: true,
                    ticks: { autoSkip: false }
                },
                y: { beginAtZero: true }
            }
        }
    });
</script>
</div>








    <div class="bg-white p-4 rounded shadow mt-6">
        <h3 class="font-bold mb-3">📜 Aktivitas Terbaru</h3>

        <table class="table-auto w-full border">
            <thead class="bg-gray-400">
                <tr>
                    <th class="px-4 py-2 border border-gray-700">Waktu</th>
                    <th class="px-4 py-2 border border-gray-700">Pengguna</th>
                    <th class="px-4 py-2 border border-gray-700">Aktivitas</th>
                    <th class="px-4 py-2 border border-gray-700">IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse($aktivitasTerbaru as $log)
                    <tr>
                        <td class="px-4 py-2 border border-gray-700">{{ $log->created_at->format('d M Y H:i') }}</td>
                        <td class="px-4 py-2 border border-gray-700">{{ $log->user->name ?? '-' }}</td>
                        <td class="px-4 py-2 border border-gray-700">{{ $log->aktivitas }}</td>
                        <td class="px-4 py-2 border border-gray-700">{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-3">Tidak ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
