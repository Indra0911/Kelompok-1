@extends('layout.app')

@section('content')
<div class="max-w-[70rem] mx-auto p-6 bg-white shadow rounded">
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-6">➕ Buat Jadwal Staff</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('manajer.jadwal.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold">Pilih Staff</label>
                <select name="staff_id" class="border rounded w-full px-3 py-2">
                    <option value="">-- Pilih Staff --</option>
                    @foreach($staffs as $staff)
                        <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold">Kegiatan</label>
                <input type="text" name="kegiatan" class="border rounded w-full px-3 py-2" placeholder="Nama kegiatan">
            </div>

            <div>
                <label class="block text-sm font-semibold">Tanggal</label>
                <input type="date" name="tanggal" class="border rounded w-full px-3 py-2">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold">Jam Mulai</label>
                    <input type="time" name="jam_mulai" class="border rounded w-full px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-semibold">Jam Selesai</label>
                    <input type="time" name="jam_selesai" class="border rounded w-full px-3 py-2">
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold">Catatan</label>
                <textarea name="keterangan" rows="3" class="border rounded w-full px-3 py-2" placeholder="Opsional"></textarea>
            </div>

            <div>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Simpan Jadwal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
