@extends('layout.app')

@section('title', 'Edit Supplier')

@section('content')
    <div class="flex items-center justify-center min-h-[85vh] px-4">
        <div class="w-full max-w-2xl bg-white p-6 rounded shadow-md">
            <h2 class="text-2xl font-semibold text-gray-800 mb-6 flex items-center gap-x-2">
                <i data-feather="edit-2" class="w-5 h-5 text-green-500"></i>
                Edit Supplier
            </h2>

            <form action="{{ route('admin.supplier.update', $supplier->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                {{-- Nama --}}
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama Supplier <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="nama" id="nama" required value="{{ old('nama', $supplier->nama) }}"
                        class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                    @error('nama')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $supplier->email) }}"
                        class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                    @error('email')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Telepon --}}
                <div>
                    <label for="telepon" class="block text-sm font-medium text-gray-700 mb-1">Telepon</label>
                    <input type="text" name="telepon" id="telepon" value="{{ old('telepon', $supplier->telepon) }}"
                        class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                    @error('telepon')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Alamat --}}
                <div>
                    <label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                    <textarea name="alamat" id="alamat" rows="3"
                        class="w-full border border-green-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">{{ old('alamat', $supplier->alamat) }}</textarea>
                    @error('alamat')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="flex items-center gap-x-4 mt-6">
                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white font-medium px-5 py-2 rounded shadow">
                        Update
                    </button>
                    <a href="{{ route('admin.supplier.index') }}" class="text-gray-600 hover:text-gray-800 hover:underline">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
