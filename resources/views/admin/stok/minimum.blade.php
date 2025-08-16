@extends('layout.app')

@section('content')
    <div class="p-6 space-y-6">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                ⚠ Pengaturan Stok Minimum
            </h1>
        </div>

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full border border-gray-200 rounded-lg text-sm">
                <thead class="bg-green-500 text-white text-xs uppercase tracking-wider text-left">
                    <tr>
                        <th class="px-5 py-3">Nama</th>
                        <th class="px-5 py-3">SKU</th>
                        <th class="px-5 py-3">Deskripsi</th>
                        <th class="px-5 py-3 text-right">Harga Beli</th>
                        <th class="px-5 py-3 text-right">Harga Jual</th>
                        <th class="px-5 py-3 text-center">Gambar</th>
                        <th class="px-5 py-3 text-center">Stok Minimum</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($produk as $p)
                        <tr class="border-t hover:bg-gray-50 transition">
                            <td class="px-5 py-3 font-medium text-gray-800">{{ $p->nama }}</td>
                            <td class="px-5 py-3">{{ $p->sku }}</td>
                            <td class="px-5 py-3 text-gray-600">{{ $p->deskripsi }}</td>
                            <td class="px-5 py-3 text-right">Rp {{ number_format($p->harga_beli, 0, ',', '.') }}</td>
                            <td class="px-5 py-3 text-right">Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                @if ($p->gambar)
                                    <img src="{{ asset('storage/' . $p->gambar) }}" alt="{{ $p->nama }}"
                                        class="h-16 w-16 object-cover rounded">
                                @else
                                    <span class="text-gray-400 italic">Tidak ada</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-center">
                                <input type="number" id="min-stok-{{ $p->id }}" value="{{ $p->stok }}"
                                    min="0"
                                    class="w-20 border border-gray-300 rounded-lg px-2 py-1 text-center shadow-sm focus:ring-2 focus:ring-green-400 focus:border-green-400 transition"
                                    onchange="autoSaveMinimum({{ $p->id }})">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function autoSaveMinimum(produkId) {
            let val = document.getElementById('min-stok-' + produkId).value;

            fetch("{{ route('admin.stok.minimum.update') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        produk_id: produkId,
                        stok: parseInt(val)
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (!data.success) {
                        alert('❌ Gagal memperbarui stok minimum');
                    }
                })
                .catch(err => console.error(err));
        }
    </script>
@endsection
F
