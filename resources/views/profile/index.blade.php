@extends('layout.app')

@section('content')
    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
        <h2 class="text-2xl font-bold mb-6">Profil Saya</h2>

        @if (session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data"
            class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
            @csrf
            @method('PUT')

            {{-- Kolom Kiri --}}
            <div class="space-y-6">
                <div class="text-center">
                    @if ($user->profile_photo)
                        <img src="{{ asset('storage/profile/' . $user->profile_photo) }}"
                            class="w-40 h-40 rounded-full mx-auto mb-2 object-cover border">
                    @else
                        <div class="w-40 h-40 rounded-full bg-gray-300 mx-auto mb-2"></div>
                    @endif

                    <input type="file" name="profile_photo" accept="image/*"
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-1 file:px-2 file:border file:rounded file:bg-blue-50 file:text-blue-700">
                    @error('profile_photo')
                        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="name" class="block text-sm font-medium">Nama</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                        class="w-full mt-1 p-2 border rounded">
                    @error('name')
                        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium">Email</label>
                    <input type="email" id="email" value="{{ $user->email }}"
                        class="w-full mt-1 p-2 border rounded bg-gray-100" disabled>
                </div>
            </div>

            {{-- Kolom Kanan --}}
            <div class="space-y-6">
                <div>
                    <label for="password" class="block text-sm font-medium">Password Baru</label>
                    <input type="password" name="password" id="password" class="w-full mt-1 p-2 border rounded">
                    @error('password')
                        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                        class="w-full mt-1 p-2 border rounded">
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
