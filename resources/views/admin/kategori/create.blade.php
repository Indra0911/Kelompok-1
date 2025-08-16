@extends('layout.app')

@section('title', 'Tambah Kategori')

@section('content')
    <div class="flex items-center justify-center min-h-[80vh] px-4">
        <div class="w-full max-w-xl bg-blue p-6 rounded shadow-md">
            <h2 class="text-2xl font-semibold text-gray-800 mb-6 flex items-center gap-x-2">
                <i data-feather="folder-plus" class="w-6 h-6 text-blue-300"></i>
                Tambah Kategori
            </h2>

            <form action="{{ route('admin.kategori.store') }}" method="POST" class="space-y-5">
                @csrf

                {{-- Nama --}}
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama <span
                            class="text-red-500">*</span></label>
                    <input type="text" id="nama" name="nama"
                        class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                        placeholder="Contoh: Elektronik" required>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4"
                        class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                        placeholder="Contoh: Produk seperti TV, Kulkas, Mesin Cuci, dll."></textarea>
                </div>

                {{-- Tombol --}}
                <div class="flex items-center gap-x-4 mt-6">
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2 rounded shadow transition">
                        Simpan
                    </button>
                    <a href="{{ route('admin.kategori.index') }}" class="text-gray-600 hover:text-green-800 hover:underline">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
