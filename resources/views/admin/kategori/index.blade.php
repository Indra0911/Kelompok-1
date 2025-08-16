@extends('layout.app')

@section('title', 'Data Kategori')

@section('content')

@if (session('error'))
<div class="bg-red-100 border border-red-300 text-red-800 text-sm px-4 py-3 rounded mb-4">
    {{ session('error') }}
</div>
@endif


                            {{-- Loading Overlay --}}
                            <div id="loading-overlay">
                                <div class="spinner"></div>
                            </div>

                            <style>
                                /* Overlay background */
                                #loading-overlay {
                                    position: fixed;
                                    width: 100%;
                                    height: 100%;
                                    background: #ffffff; /* bisa ganti warna */
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    z-index: 9999;
                                }

                                /* Animasi spinner */
                                .spinner {
                                    width: 50px;
                                    height: 50px;
                                    border: 5px solid #ccc;
                                    border-top: 5px solid #4caf50;
                                    border-radius: 50%;
                                    animation: spin 1s linear infinite;
                                }

                                @keyframes spin {
                                    0% { transform: rotate(0deg); }
                                    100% { transform: rotate(360deg); }
                                }

                                /* Fade out animation */
                                .fade-out {
                                    animation: fadeOut 0.5s ease forwards;
                                }

                                @keyframes fadeOut {
                                    to { opacity: 0; visibility: hidden; }
                                }
                            </style>

                            <script>
                                // Sembunyikan loading setelah halaman selesai dimuat
                                window.addEventListener("load", function() {
                                    const overlay = document.getElementById("loading-overlay");
                                    overlay.classList.add("fade-out");
                                    setTimeout(() => overlay.style.display = "none", 500);
                                });
                            </script>



<div class="max-w-5xl mx-auto p-6 bg-white shadow rounded">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-800">📦 Data Kategori</h2>
        <a href="{{ route('admin.kategori.create') }}"
            class="bg-green-500 hover:bg-green-800 text-white text-sm font-medium px-4 py-2 rounded shadow transition">
            + Tambah Kategori
        </a>
    </div>

    {{-- Notifikasi Sukses --}}
    @if (session('success'))
        <div class="bg-green-100 border border-green-300 text-green-800 text-sm px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form Hapus Banyak --}}
    <form id="bulkDeleteForm" action="{{ route('admin.kategori.destroyMultiple') }}" method="POST">
        @csrf
        @method('DELETE')

        {{-- Tombol Hapus Terpilih --}}
        <div class="mb-3">
            <button type="submit"
                class="bg-red-500 hover:bg-red-700 text-white text-sm px-4 py-2 rounded shadow transition"
                onclick="return confirm('Yakin ingin menghapus kategori terpilih?')">
                🗑️ Hapus Terpilih
            </button>
        </div>

        {{-- Tabel Data --}}
        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-700 table-auto">
                <thead class="bg-green-500 text-white text-xs uppercase tracking-wider text-left">
                    <tr>
                        <th class="px-4 py-3">
                            <input type="checkbox" id="selectAll">
                        </th>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Deskripsi</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kategori as $k)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <input type="checkbox" name="ids[]" value="{{ $k->id }}">
                            </td>
                            <td class="px-4 py-3">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $k->nama }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $k->deskripsi }}</td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex justify-center items-center gap-x-4">
                                    {{-- Edit --}}
                                    <a href="{{ route('admin.kategori.edit', $k->id) }}"
                                        class="group text-blue-700 hover:text-blue-400 transition duration-150"
                                        title="Edit">
                                        <i data-feather="edit" class="h-5 w-5 relative top-[-1px]"></i>
                                    </a>
                                    {{-- Hapus Satuan --}}
                                    <form action="{{ route('admin.kategori.destroy', $k->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus kategori ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus"
                                            class="group text-red-600 hover:text-red-400 transition duration-150">
                                            <i data-feather="trash-2" class="h-5 w-5 relative top-[-1px]"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-gray-500 py-4">Belum ada data kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </form>
</div>

{{-- Script untuk Select All --}}
<script>
    document.getElementById('selectAll').addEventListener('change', function() {
        let checkboxes = document.querySelectorAll('input[name="ids[]"]');
        checkboxes.forEach(cb => cb.checked = this.checked);
    });
</script>
@endsection
