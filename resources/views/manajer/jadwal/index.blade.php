@extends('layout.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-6">📅 Jadwal Staff</h1>

    <div class="bg-white shadow rounded p-4 overflow-x-auto">
        <table class="table-auto w-full border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Tanggal</th>
                    <th class="border p-2">Jam</th>
                    <th class="border p-2">Kegiatan</th>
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
                        <td class="border p-2">{{ $jadwal->laporan ?? '-' }}</td>
                        <td class="border p-2">
                            @if($jadwal->status === 'Accepted')
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">Accepted</span>
                            @else
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-sm">In Review</span>
                            @endif
                        </td>
                        <td class="border p-2">
                            @if($jadwal->status !== 'Accepted')
                                <form action="{{ route('manajer.jadwal.updateStatus', $jadwal->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="Accepted">
                                    <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">
                                        Accept
                                    </button>
                                </form>
                            @else
                                <span class="text-gray-400">✔ Sudah Diterima</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="border p-4 text-center text-gray-500">
                            Tidak ada jadwal.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
