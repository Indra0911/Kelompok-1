@extends('layout.app')

@section('content')
    <div class="max-w-6xl mx-auto p-6 bg-white rounded-lg shadow-sm">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-2xl font-bold text-gray-800">ℹ️ Atribut Produk</h1>

            <button onclick="openModal('Tambah-Atribut')"
                class="bg-green-500 hover:bg-green-700 text-white text-sm font-medium px-4 py-2 rounded shadow transition">
                + Tambah Atribut
            </button>
        </div>

        @if (session('success'))
            <div class="mb-4 px-4 py-2 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-700 table-auto">
                <thead class="bg-green-500 text-white text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3">Produk</th>
                        <th class="px-4 py-3">Warna</th>
                        <th class="px-4 py-3">Ukuran</th>
                        <th class="px-4 py-3">Berat</th>
                        <th class="px-4 py-3">Material</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($atribut as $item)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $item->produk->nama ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $item->warna }}</td>
                            <td class="px-4 py-3">{{ $item->ukuran }}</td>
                            <td class="px-4 py-3">{{ $item->berat }}</td>
                            <td class="px-4 py-3">{{ $item->material }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center space-x-4">
                                    <a href="{{ route('admin.atribut.edit', $item->id) }}"
                                        class="text-blue-600 hover:scale-110 transition-transform" title="Edit">
                                        <i data-feather="edit" class="w-5 h-5"></i>
                                    </a>

                                    <form action="{{ route('admin.atribut.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:scale-110 transition-transform"
                                            title="Hapus">
                                            <i data-feather="trash-2" class="w-5 h-5"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500 italic">
                                Belum ada data atribut.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Tambah Atribut --}}
    <div id="Tambah-Atribut" tabindex="-1" aria-hidden="true"
        class="hidden fixed inset-0 z-50 items-center justify-center bg-black/50 backdrop-blur-sm"
        onclick="if(event.target === this) closeModal('Tambah-Atribut')">

        <div class="w-full max-w-lg bg-white rounded-2xl shadow-xl transform transition-all animate-fade-in">
            {{-- Header --}}
            <div class="flex items-center justify-between p-5 border-b border-gray-200">
                <h1 class="text-xl font-semibold text-gray-800">➕ Tambah Atribut Produk</h1>
                <button type="button" onclick="closeModal('Tambah-Atribut')"
                    class="text-gray-400 hover:text-gray-600 transition">
                    ✕
                </button>
            </div>

            {{-- Form --}}
            <form action="{{ route('admin.atribut.store') }}" method="POST" class="p-6 space-y-4">
                @csrf

                <div>
                    <label for="produk_id" class="block text-sm font-medium text-gray-700 mb-1">Produk</label>
                    <select name="produk_id" id="produk_id"
                        class="w-full border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @foreach ($produk as $item)
                            <option value="{{ $item->id }}">{{ $item->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Warna</label>
                    <input type="text" name="warna"
                        class="w-full border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ukuran</label>
                    <input type="text" name="ukuran"
                        class="w-full border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Berat</label>
                    <input type="text" name="berat"
                        class="w-full border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Material</label>
                    <input type="text" name="material"
                        class="w-full border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" />
                </div>

                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                    <button type="button" onclick="closeModal('Tambah-Atribut')"
                        class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(-10px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        .animate-fade-in {
            animation: fade-in 0.25s ease-out;
        }
    </style>

    <script>
        function openModal(id) {
            const modal = document.getElementById(id);
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }
    </script>
@endsection
