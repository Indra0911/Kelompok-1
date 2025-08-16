@extends('layout.app')

@section('content')
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-6">📅 Dashboard Staff</h1>

        {{-- Info ringkasan --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-blue-600 text-white p-4 rounded shadow">
                <p class="text-sm">Transaksi Pending</p>
                <h3 class="text-2xl font-bold">{{ $pendingCount }}</h3>
            </div>
            <div class="bg-green-600 text-white p-4 rounded shadow">
                <p class="text-sm">Total Jadwal</p>
                <h3 class="text-2xl font-bold">{{ $jadwals->count() }}</h3>
            </div>
            <div class="bg-yellow-500 text-white p-4 rounded shadow">
                <p class="text-sm">Jadwal In Review</p>
                <h3 class="text-2xl font-bold">{{ $jadwals->where('status', 'In Review')->count() }}</h3>
            </div>
        </div>

        {{-- Tabel jadwal --}}
        <div class="bg-white shadow rounded p-4 overflow-x-auto">
            <table class="table-auto w-full border-collapse">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border p-2">Tanggal</th>
                        <th class="border p-2">Jam</th>
                        <th class="border p-2">Kegiatan</th>
                        <th class="border p-2">Catatan Manajer</th>
                        <th class="border p-2">Laporan Staff</th>
                        <th class="border p-2">Status</th>
                        <th class="border p-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwals as $jadwal)
                        <tr>
                            <td class="border p-2">{{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d M Y') }}</td>
                            <td class="border p-2">{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</td>
                            <td class="border p-2">{{ $jadwal->kegiatan }}</td>
                            <td class="border p-2">{{ $jadwal->keterangan ?? '-' }}</td>
                            <td class="border p-2">{{ $jadwal->laporan ?? '-' }}</td>

                            {{-- Status --}}
                            <td class="border p-2">
                                @if ($jadwal->status === 'Accepted')
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">Accepted</span>
                                @else
                                    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-sm">In Review</span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td class="border p-2 text-center">
                                @if ($jadwal->status !== 'Accepted')
                                    <form action="{{ route('staff.updateLaporan', $jadwal->id) }}" method="POST"
                                        class="flex gap-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="laporan" placeholder="Tulis laporan..."
                                            class="border rounded px-2 py-1 text-sm w-full" value="{{ $jadwal->laporan }}">
                                        <button type="submit"
                                            class="bg-{{ $jadwal->laporan ? 'yellow' : 'blue' }}-600 text-white px-3 py-1 rounded text-sm hover:bg-{{ $jadwal->laporan ? 'yellow' : 'blue' }}-700">
                                            {{ $jadwal->laporan ? 'Edit' : 'Simpan' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="text-green-600 text-2xl">✅</span>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="border p-4 text-center text-gray-500">
                                Tidak ada jadwal untuk ditampilkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- SweetAlert/Notifikasi untuk transaksi pending --}}
    @if ($pendingCount > 0)
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <style>
            .no-scroll .swal2-html-container {
                overflow: visible !important;
                max-height: none !important;
            }

            .no-scroll .swal2-popup {
                height: auto !important;
            }
        </style>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    title: '🔔 Transaksi Pending!',
                    html: `
                Ada <b>{{ $pendingCount }}</b> transaksi yang masih pending.<br><br>
                <a href="{{ route('staff.konfirmasi', ['status' => 'pending']) }}"
                   style="display:inline-block; background:#3B82F6; color:white; padding:8px 16px; border-radius:6px; text-decoration:none;">
                   Lihat Sekarang
                </a>
            `,
                    icon: 'warning',
                    showConfirmButton: false,
                    allowOutsideClick: true,
                    customClass: {
                        popup: 'no-scroll'
                    }
                });
            });
        </script>
    @endif
@endsection
