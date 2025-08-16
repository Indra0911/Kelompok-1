@extends('layout.app')

@section('content')
<div class="max-w-[80rem] mx-auto p-6 bg-white shadow rounded">
        {{-- Header --}}
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                📋 Daftar Supplier
            </h1>
            <button onclick="openModal('Tambah-Supplier')"
                class="bg-green-500 hover:bg-green-600 text-white text-sm font-semibold px-5 py-2.5 rounded-lg shadow transition duration-200 flex items-center gap-2">
                <i data-feather="plus" class="w-4 h-4"></i> Tambah Supplier
            </button>
        </div>

        {{-- Alert Success --}}
        @if (session('success'))
            <div class="bg-green-50 border border-green-300 text-green-800 text-sm px-4 py-3 rounded-lg shadow mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- Table --}}
        <div class="overflow-x-auto rounded-lg border border-gray-200 shadow-sm">
            <table class="w-full text-sm text-gray-700">
                <thead class="bg-green-500 text-white text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Telepon</th>
                        <th class="px-4 py-3">Alamat</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($supplier as $sp)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3 font-medium">{{ $sp->nama }}</td>
                            <td class="px-4 py-3">{{ $sp->email }}</td>
                            <td class="px-4 py-3">{{ $sp->telepon }}</td>
                            <td class="px-4 py-3">{{ $sp->alamat }}</td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex justify-center items-center gap-3">
                                    {{-- Edit --}}
                                    <a href="{{ route('admin.supplier.edit', $sp->id) }}"
                                        class="text-blue-600 hover:text-blue-400 transition" title="Edit">
                                        <i data-feather="edit" class="w-5 h-5"></i>
                                    </a>
                                    {{-- Hapus --}}
                                    <form action="{{ route('admin.supplier.destroy', $sp->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus"
                                            class="text-red-600 hover:text-red-400 transition">
                                            <i data-feather="trash-2" class="w-5 h-5"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-gray-500">Belum ada data supplier.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Tambah Supplier --}}
    <div id="Tambah-Supplier" tabindex="-1" aria-hidden="true"
        class="hidden fixed inset-0 z-50 items-center justify-center bg-black bg-opacity-50 backdrop-blur-sm px-4">
        <div class="w-full max-w-lg bg-white rounded-xl shadow-lg p-6 transform transition-all scale-95 opacity-0"
            id="modal-content">

            {{-- Header --}}
            <div class="flex items-center gap-3 mb-6">
                <div class="bg-blue-100 p-2 rounded-lg">
                    <i data-feather="truck" class="w-6 h-6 text-blue-600"></i>
                </div>
                <h2 class="text-xl font-bold text-gray-800">Tambah Supplier</h2>
            </div>

            {{-- Form --}}
            <form action="{{ route('admin.supplier.store') }}" method="POST" class="space-y-4">
                @csrf

                {{-- Nama Supplier --}}
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">
                        Nama Supplier <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama" id="nama" required value="{{ old('nama') }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:border-blue-400">
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:border-blue-400">
                </div>

                {{-- Telepon --}}
                <div>
                    <label for="telepon" class="block text-sm font-medium text-gray-700 mb-1">Telepon</label>
                    <input type="text" name="telepon" id="telepon" value="{{ old('telepon') }}"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:border-blue-400">
                </div>

                {{-- Alamat --}}
                <div>
                    <label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                    <textarea name="alamat" id="alamat" rows="3"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:border-blue-400">{{ old('alamat') }}</textarea>
                </div>

                {{-- Tombol --}}
                <div class="flex justify-end gap-3 pt-4 border-t">
                    <button type="button" onclick="closeModal('Tambah-Supplier')"
                        class="px-4 py-2 rounded-lg border border-gray-300 hover:bg-gray-100 transition">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-5 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white shadow transition">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Script Modal --}}
    <script>
        function openModal(id) {
            const modal = document.getElementById(id);
            const modalContent = modal.querySelector('#modal-content');

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');

            setTimeout(() => {
                modalContent.classList.remove('scale-95', 'opacity-0');
                modalContent.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            const modalContent = modal.querySelector('#modal-content');

            modalContent.classList.remove('scale-100', 'opacity-100');
            modalContent.classList.add('scale-95', 'opacity-0');

            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }, 200);
        }
    </script>

    <style>
        #modal-content {
            transition: all 0.25s ease-out;
        }
    </style>
@endsection
