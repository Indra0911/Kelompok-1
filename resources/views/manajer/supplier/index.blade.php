@extends('layout.app')

@section('content')
    <div class="p-6 space-y-6">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-800">📋 Daftar Supplier</h1>

        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-300 text-green-800 text-sm px-4 py-3 rounded shadow">
                {{ session('success') }}
            </div>
        @endif

        <form method="GET" class="mb-4">

            <input type="text" name="search" placeholder="Cari nama supplier..." value="{{ request('search') }}"
                class="form-input rounded-lg focus:ring-2 focus:ring-green-500 border-gray-300 w-1/3" />
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded ml-2">Cari</button>
        </form>


        <div class="bg-white shadow-md rounded-lg overflow-x-auto">
            <table class="min-w-full table-auto text-sm text-gray-700">
                <thead class="bg-green-500 text-white text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Telepon</th>
                        <th class="px-4 py-3">Alamat</th>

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

                            <div class="flex justify-center items-center gap-x-4">
                            </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-gray-500">Belum ada data supplier.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
