@extends('layout.app')

@section('content')
<div class="p-6 space-y-6">
    <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
        📦 Stok Opname
    </h1>

    {{-- Tabel input stok tetap ada --}}
    <div class="bg-white shadow-md rounded-lg overflow-x-auto">
        <table class="min-w-full table-auto text-sm text-gray-700">
            <thead class="bg-green-500 text-white">
                <tr>
                    <th class="px-4 py-2 text-left">NAMA</th>
                    <th class="px-4 py-2 text-left">SKU</th>
                    <th class="px-4 py-2 text-center">STOK SISTEM</th>
                    <th class="px-4 py-2 text-center">STOK FISIK</th>
                    <th class="px-4 py-2 text-center">SELISIH</th>
                    <th class="px-4 py-2 text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @foreach($produk as $p)
                    <tr class="border-b">
                        <td class="px-4 py-2">{{ $p->nama }}</td>
                        <td class="px-4 py-2">{{ $p->sku }}</td>
                        <td class="px-4 py-2 text-center stok-sistem">{{ $p->realstok }}</td>
                        <td class="px-4 py-2 text-center">
                            <input type="number"
                                   class="stok-fisik border rounded p-1 w-20 text-center"
                                   data-id="{{ $p->id }}">
                        </td>
                        <td class="px-4 py-2 text-center selisih">0</td>
                        <td class="px-4 py-2 text-center">
                            <form method="POST" action="{{ route('staff.opname.store', $p->id) }}" class="opname-form">

                                @csrf
                                <input type="hidden" name="produk_id" value="{{ $p->id }}">
                                <input type="hidden" name="stok_fisik" class="stok-fisik-hidden">
                                <input type="hidden" name="keterangan" class="keterangan-hidden">

                                <button type="button" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded btn-submit">
                                    Simpan
                                </button>
                            </form>

                            <!-- Modal -->
                            <div id="confirmModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                                <div class="bg-white p-6 rounded shadow-md">
                                    <p>Apakah yakin ingin menyimpan data opname?</p>
                                    <button id="confirmYes" class="bg-green-500 px-4 py-2 rounded text-white">Ya</button>
                                    <button id="confirmNo" class="bg-gray-300 px-4 py-2 rounded ml-2">Batal</button>
                                </div>
                            </div>

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>


    {{-- Riwayat Stok Opname --}}
<div class="bg-white shadow-md rounded-lg overflow-x-auto mt-10">
    <h2 class="text-xl font-bold text-gray-800 px-4 py-3 border-b">📜 Riwayat Opname</h2>
    <table class="min-w-full table-auto text-sm text-gray-700">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-4 py-2 text-left">Tanggal</th>
                <th class="px-4 py-2 text-left">Produk</th>
                <th class="px-4 py-2 text-center">Stok Sistem</th>
                <th class="px-4 py-2 text-center">Stok Fisik</th>
                <th class="px-4 py-2 text-center">Selisih</th>
                <th class="px-4 py-2 text-left">Keterangan</th>
                <th class="px-4 py-2 text-center">Status</th>
                <th class="px-4 py-2 text-center">Catatan / Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($riwayat as $r)
                <tr class="border-b">
                    <td class="px-4 py-2">{{ $r->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-2">{{ $r->produk->nama }}</td>
                    <td class="px-4 py-2 text-center">{{ $r->stok_sistem }}</td>
                    <td class="px-4 py-2 text-center">{{ $r->stok_fisik }}</td>
                    <td class="px-4 py-2 text-center">{{ $r->stok_fisik - $r->stok_sistem }}</td>
                    <td class="px-4 py-2">{{ $r->keterangan }}</td>
                    <td class="px-4 py-2 text-center">
                        @if($r->status == 'pending')
                            <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">⏳ Pending</span>
                        @elseif($r->status == 'disetujui')
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">✅ Disetujui</span>
                        @elseif($r->status == 'ditolak')
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">❌ Ditolak</span>
                        @endif
                    </td>
                    <td class="px-4 py-2 text-center">
                        @if($r->status == 'ditolak')
                            <button
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded"
                                onclick="openPerbaikiModal('{{ $r->id }}', '{{ $r->stok_fisik }}', '{{ $r->keterangan }}', '{{ $r->catatan }}')">
                                Perbaiki
                            </button>
                        @else
                            {{ $r->catatan ?? '-' }}
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-4 py-3 text-center text-gray-500">Belum ada riwayat opname</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>


    {{-- Modal Perbaiki --}}
    <div id="perbaikiModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
        <div class="bg-white rounded-lg shadow-lg w-96 p-6">
            <h2 class="text-lg font-bold mb-4">Perbaiki Stok Opname</h2>
            <div class="mb-3">
                <label class="font-semibold">Catatan Manajer:</label>
                <p id="catatanManajer" class="text-gray-700 italic"></p>
            </div>
            <form id="perbaikiForm" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="block font-semibold">Stok Fisik</label>
                    <input type="number" name="stok_fisik" id="stokFisik" class="w-full border rounded px-2 py-1" required>
                </div>
                <div class="mb-3">
                    <label class="block font-semibold">Keterangan</label>
                    <textarea name="keterangan" id="keteranganOpname" class="w-full border rounded px-2 py-1"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closePerbaikiModal()" class="bg-gray-400 px-3 py-1 rounded text-white">Batal</button>
                    <button type="submit" class="bg-blue-500 px-3 py-1 rounded text-white">Kirim Ulang</button>
                </div>
            </form>
        </div>
    </div>

<script>
function openPerbaikiModal(id, stok_fisik, keterangan, catatan) {
    document.getElementById('stokFisik').value = stok_fisik;
    document.getElementById('keteranganOpname').value = keterangan;
    document.getElementById('catatanManajer').innerText = catatan;
    document.getElementById('perbaikiForm').action = '/staff/opname/' + id + '/perbaiki';
    document.getElementById('perbaikiModal').classList.remove('hidden');
}
function closePerbaikiModal() {
    document.getElementById('perbaikiModal').classList.add('hidden');
}
</script>







{{-- HITUNG SELISIH --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.querySelectorAll('.stok-fisik').forEach(input => {
    input.addEventListener('input', function() {
        const row = this.closest('tr');
        const stokSistem = parseInt(row.querySelector('.stok-sistem').textContent);
        const stokFisik = parseInt(this.value) || 0;
        const selisih = stokFisik - stokSistem;

        row.querySelector('.selisih').textContent = selisih;
        row.querySelector('.stok-fisik-hidden').value = stokFisik;
    });
});

// Modal input keterangan sebelum submit
document.querySelectorAll('.btn-submit').forEach(btn => {
    btn.addEventListener('click', function() {
        const form = this.closest('.opname-form');
        Swal.fire({
            title: 'Tambahkan Keterangan',
            input: 'text',
            inputPlaceholder: 'Masukkan keterangan...',
            showCancelButton: true,
            confirmButtonText: 'Simpan',
            cancelButtonText: 'Batal',
            preConfirm: (keterangan) => {
                if (!keterangan) {
                    Swal.showValidationMessage('Keterangan wajib diisi');
                }
                return keterangan;
            }
        }).then((result) => {
            if (result.isConfirmed) {
                form.querySelector('.keterangan-hidden').value = result.value;
                form.submit();
            }
        });
    });
});
</script>


{{-- NOTIF DI TOLAK --}}
@if($rejectedOpname)
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            Swal.fire({
                icon: 'error',
                title: '❌ Opname Ditolak',
                html: 'Catatan dari manajer:<br><b>{{ $rejectedOpname->catatan }}</b>',
                confirmButtonText: 'Tutup'
            });
        });
    </script>
@endif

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
