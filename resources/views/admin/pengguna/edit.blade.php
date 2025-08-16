@extends('layout.app')

@section('content')
    <div class="flex justify-center items-center min-h-screen bg-gray-50">
        <div class="w-full max-w-xl bg-white rounded-xl shadow-md p-6">
            <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">✏️ Edit Pengguna</h1>

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 p-4 rounded mb-4">
                    <ul class="list-disc pl-5 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.pengguna.update', $pengguna->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block font-medium text-gray-700 mb-1">Nama</label>
                    <input id="name" name="name" value="{{ $pengguna->name }}"
                                             class="w-full border rounded px-3 py-2 focus:border-green-500 focus:ring focus:ring-green-400 focus:ring-opacity-50"
                     required>

                </div>

                <div>
                    <label for="email" class="block font-medium text-gray-700 mb-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ $pengguna->email }}"
                                             class="w-full border rounded px-3 py-2 focus:border-green-500 focus:ring focus:ring-green-400 focus:ring-opacity-50"
                     required>

                </div>

                <div>
                    <label for="role" class="block font-medium text-gray-700 mb-1">Role</label>
                    <select id="role" name="role"
                                             class="w-full border rounded px-3 py-2 focus:border-green-500 focus:ring focus:ring-green-400 focus:ring-opacity-50"
                     required>

                        <option value="admin" {{ $pengguna->role == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="manajer" {{ $pengguna->role == 'manajer' ? 'selected' : '' }}>Manajer</option>
                        <option value="staff" {{ $pengguna->role == 'staff' ? 'selected' : '' }}>Staff</option>
                    </select>
                </div>

                <div class="flex justify-end items-center gap-4">
                    <button type="submit"
                        class="bg-green-500 hover:bg-green-800 text-white font-semibold px-6 py-2 rounded shadow">
                        Simpan Perubahan
                    </button>
                    <a href="{{ url()->previous() }}"
                       class="text-gray-600 hover:text-gray-800 hover:underline">
                        Batal
                    </a>
                </div>

            </form>
        </div>
    </div>
@endsection
