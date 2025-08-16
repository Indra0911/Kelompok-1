@extends('layout.app')

@section('content')
<div class="max-w-[70rem] mx-auto p-6 bg-white shadow rounded">
    <div class="p-6 space-y-6">
        <h1 class="text-2xl font-bold text-gray-800">📊 Riwayat Stok Opname</h1>

        {{-- Tombol Jadwal --}}
        <div class="flex items-center gap-3 mb-4">
            <a href="{{ route('manajer.jadwal.create') }}" class="flex items-center gap-2 bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-800 transition">
                <i data-feather="calendar"></i>
                <span>Tambah Jadwal</span>
            </a>

            <a href="{{ route('manajer.jadwal.index') }}" class="flex items-center gap-2 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-800 transition">
                <i data-feather="list"></i>
                <span>Lihat Jadwal Staff</span>
            </a>
        </div>

        <script> feather.replace(); </script>

        {{-- Table --}}
        <div class="bg-white shadow-md rounded-lg overflow-x-auto">
            <table class="min-w-full table-auto text-sm text-gray-700 border border-gray-300">
                <thead class="bg-green-600 text-white">
                    <tr>
                        <th class="px-4 py-2 border border-gray-300">NO</th>
                        <th class="px-4 py-2 border border-gray-300">NAMA PRODUK</th>
                        <th class="px-4 py-2 border border-gray-300">JUMLAH OPNAME</th>
                        <th class="px-4 py-2 border border-gray-300">PERUBAHAN TERAKHIR</th>
                        <th class="px-4 py-2 border border-gray-300">STATUS</th>
                        <th class="px-4 py-2 border border-gray-300">CATATAN</th>
                        <th class="px-4 py-2 border border-gray-300">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($opnames as $index => $opname)
                        @php
                            $selisih = $opname->stok_fisik - $opname->stok_sistem;
                            $perubahan = ($selisih >= 0 ? '+' : '') . $selisih . ' unit pada ' . $opname->updated_at->format('d M Y');
                        @endphp
                        <tr class="hover:bg-gray-100">
                            <td class="px-4 py-2 border border-gray-300 text-center">{{ $index + 1 }}</td>
                            <td class="px-4 py-2 border border-gray-300">{{ $opname->produk->nama ?? '-' }}</td>
                            <td class="px-4 py-2 border border-gray-300 text-center">{{ $opname->stok_sistem }} → {{ $opname->stok_fisik }}</td>
                            <td class="px-4 py-2 border border-gray-300">
                                <span class="{{ $selisih >= 0 ? 'text-blue-600 font-semibold' : 'text-red-600 font-semibold' }}">
                                    {{ $perubahan }}
                                </span>
                            </td>

                            {{-- STATUS --}}
                            <td class="px-4 py-2 border border-gray-300 text-center">
                                @if($opname->status === 'pending')
                                    <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">⏳ Pending</span>
                                @elseif($opname->status === 'disetujui')
                                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">✅ Disetujui</span>
                                @elseif($opname->status === 'ditolak')
                                    <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">❌ Ditolak</span>
                                @endif
                            </td>

                            {{-- CATATAN PENOLAKAN --}}
                            <td class="px-4 py-2 border border-gray-300">{{ $opname->catatan ?? '-' }}</td>

                            {{-- AKSI --}}
                            <td class="px-4 py-2 border border-gray-300 text-center flex gap-2 justify-center">
                                <a href="{{ route('manajer.opname.show', $opname->id) }}" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded shadow">
                                    Detail
                                </a>

                                @if($opname->status === 'pending')
                                    <form method="POST" action="{{ route('manajer.opname.approve', $opname->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded shadow">
                                            Setujui
                                        </button>
                                    </form>

                                    <button type="button" onclick="openRejectModal({{ $opname->id }})" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded shadow">
                                        Tolak
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Penolakan --}}
<div id="rejectModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded-lg shadow-lg w-96">
        <h2 class="text-lg font-bold mb-4">Tolak Stok Opname</h2>
        <form id="rejectForm" method="POST">
            @csrf
            @method('PUT')
            <textarea name="catatan" placeholder="Masukkan alasan penolakan..." class="w-full border rounded p-2 mb-4" required></textarea>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeRejectModal()" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded">Batal</button>
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">Tolak</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openRejectModal(id) {
        document.getElementById('rejectForm').action = `/manajer/opname/${id}/reject`;
        document.getElementById('rejectModal').classList.remove('hidden');
    }
    function closeRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
    }
</script>
@endsection
