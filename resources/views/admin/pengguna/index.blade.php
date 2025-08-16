@extends('layout.app')

@section('content')
    <div class="max-w-5xl mx-auto p-6 bg-white shadow rounded">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">👥 Kelola Pengguna</h1>

        <div class="flex justify-end mb-4">
            <a href="{{ route('admin.pengguna.create') }}"
               class="bg-green-500 hover:bg-green-800 text-white px-5 py-2 rounded shadow inline-block">
               +Tambah Pengguna
            </a>
        </div>


        @if (session('success'))
            <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full border border-gray-200 rounded-lg text-sm">
                <thead class="bg-green-500 text-white text-xs uppercase tracking-wider text-left">
                    <tr>
                        <th class="px-4 py-2 font-semibold text-white-100">Nama</th>
                        <th class="px-4 py-2 font-semibold text-white-100">Email</th>
                        <th class="px-4 py-2 font-semibold text-white-100">Role</th>
                        <th class="px-4 py-2 font-semibold text-white-100">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-500">
                    @forelse($users as $pengguna)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2">{{ $pengguna->name }}</td>
                            <td class="px-4 py-2">{{ $pengguna->email }}</td>
                            <td class="px-4 py-2 capitalize">{{ $pengguna->role }}</td>
                            <td class="px-4 py-2 flex gap-2 items-center">
                                <a href="{{ route('admin.pengguna.edit', $pengguna->id) }}"
                                    class="text-blue-600 hover:text-blue-800" title="Edit">
                                    <i data-feather="edit"></i>
                                </a>

                                <form action="{{ route('admin.pengguna.destroy', $pengguna->id) }}" method="POST"
                                    onsubmit="return confirm('Hapus pengguna ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800" title="Hapus">
                                        <i data-feather="trash-2"></i>
                                    </button>
                                </form>
                            </td>
                        @empty
                        <tr>
                            <td colspan="4" class="px-4 py-4 text-center text-gray-500">Belum ada pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
