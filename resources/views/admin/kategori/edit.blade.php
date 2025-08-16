@extends('layout.app')

@section('title', 'Edit Kategori')

@section('content')
    <div class="flex items-center justify-center min-h-[85vh] px-4">
        <div class="w-full max-w-xl bg-white p-6 rounded shadow-md">
            <h2 class="text-2xl font-semibold text-gray-800 mb-6 flex items-center gap-x-2">
                <i data-feather="folder" class="w-6 h-6 text-yellow-500"></i>
                Edit Kategori
            </h2>

            <form action="{{ route('kategori.update', $kategori->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                {{-- Nama --}}
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama', $kategori->nama) }}"
                        class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"
                        required>
                    @error('nama')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="3"
                        class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="flex items-center gap-x-4 mt-6">
                    <button type="submit"
                        class="bg-green-500 hover:bg-green-600 text-white font-medium px-5 py-2 rounded shadow">
                        Update
                    </button>
                    <a href="{{ route('admin.kategori.index') }}" class="text-gray-600 hover:text-green-800 hover:underline">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
