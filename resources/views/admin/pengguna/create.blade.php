@extends('layout.app')

@section('content')
<div class="flex justify-center items-center min-h-screen bg-gradient-to-r from-blue-200 to-purple-200">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">👤 Tambah Pengguna</h1>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 p-4 rounded mb-6">
                <ul class="list-disc pl-5 text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.pengguna.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <input name="name" id="name" placeholder="Nama Lengkap"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-green-400"
                    required>
            </div>

            <div>
                <input name="email" type="email" id="email" placeholder="Email"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-green-400"
                    required>
            </div>

            <div>
                <select name="role" id="role"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-green-400"
                    required>
                    <option value="">-- Pilih Role --</option>
                    <option value="admin">Admin</option>
                    <option value="manajer">Manajer</option>
                    <option value="staff">Staff</option>
                </select>
            </div>

            <div>
                <input name="password" type="password" id="password" placeholder="Password"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-green-400"
                    required>
            </div>

            <div>
                <input name="password_confirmation" type="password" id="password_confirmation"
                    placeholder="Konfirmasi Password"
                    class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-green-400"
                    required>
            </div>

            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg shadow-md transition">
                Simpan
            </button>

            <div class="text-center mt-4">
                <a href="{{ url()->previous() }}" class="text-gray-600 hover:text-blue-600 text-sm">
                    Batal & Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
