 @extends('layout.app')

 @section('content')
     <div class="max-w-5xl mx-auto p-6 bg-white shadow rounded">
         <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-2">
             ✏️ Edit Produk
         </h1>

         {{-- Error --}}
         @if ($errors->any())
             <div class="bg-red-100 border border-red-300 text-red-800 text-sm px-4 py-3 rounded shadow">
                 <ul class="list-disc ml-5">
                     @foreach ($errors->all() as $error)
                         <li>{{ $error }}</li>
                     @endforeach
                 </ul>
             </div>
         @endif

         {{-- Form --}}
         <form action="{{ route('admin.produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data"
             class="space-y-4">
             @csrf
             @method('PUT')

             {{-- Gambar --}}
             <div>
                 @if ($produk->gambar)
                     <div class="mt-4">
                         <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Saat Ini</label>
                         <div class="flex items-center gap-4 border border-gray-200 rounded p-3 shadow-sm bg-gray-50">
                             <img src="{{ asset('storage/' . $produk->gambar) }}" alt="Gambar Produk"
                                 class="h-32 w-32 object-cover rounded-md border border-gray-300">
                             <div>
                                 <p class="text-sm text-gray-700">Nama File:</p>
                                 <p class="text-sm font-medium text-gray-900 break-all">{{ basename($produk->gambar) }}</p>
                             </div>
                         </div>
                     </div>
                 @endif
                 <label class="block text-sm font-medium text-gray-700">Gambar</label>
                 <input type="file" name="image" class="w-full mt-1 rounded-lg">
             </div>

             {{-- Nama --}}
             <div>
                 <label class="block text-sm font-medium text-gray-700">Nama Produk</label>
                 <input type="text" name="nama" value="{{ old('nama', $produk->nama) }}"
                     class="w-full border rounded px-3 py-2 focus:border-green-500 focus:ring focus:ring-green-400 focus:ring-opacity-50"
                     required>
             </div>

             {{-- SKU --}}
             <div>
                 <label for="sku" class="block text-sm font-medium text-gray-700">SKU</label>
                 <input type="text" name="sku" id="sku"
                     class="w-full border rounded px-3 py-2 focus:border-green-500 focus:ring focus:ring-green-400 focus:ring-opacity-50"
                     value="{{ old('sku', $produk->sku) }}">
             </div>

             {{-- Kategori & Supplier --}}
             <div class="grid grid-cols-2 gap-4">
                 <div>
                     <label class="block text-sm font-medium text-gray-700">Kategori</label>
                     <select name="kategori_id"
                         class="w-full border rounded px-3 py-2 focus:border-green-500 focus:ring focus:ring-green-400 focus:ring-opacity-50"
                         required>
                         @foreach ($kategori as $k)
                             <option value="{{ $k->id }}" {{ $produk->kategori_id == $k->id ? 'selected' : '' }}>
                                 {{ $k->nama }}
                             </option>
                         @endforeach
                     </select>
                 </div>
                 <div>
                     <label class="block text-sm font-medium text-gray-700">Supplier</label>
                     <select name="supplier_id"
                         class="w-full border rounded px-3 py-2 focus:border-green-500 focus:ring focus:ring-green-400 focus:ring-opacity-50"
                         required>
                         @foreach ($supplier as $s)
                             <option value="{{ $s->id }}" {{ $produk->supplier_id == $s->id ? 'selected' : '' }}>
                                 {{ $s->nama }}
                             </option>
                         @endforeach
                     </select>
                 </div>
             </div>

             {{-- Harga --}}
             <div class="grid grid-cols-2 gap-4">
                 <div>
                     <label class="block text-sm font-medium text-gray-700">Harga Beli</label>
                     <input type="number" name="harga_beli" value="{{ $produk->harga_beli }}"
                         class="w-full border rounded px-3 py-2 focus:border-green-500 focus:ring focus:ring-green-400 focus:ring-opacity-50"
                         required>
                 </div>
                 <div>
                     <label class="block text-sm font-medium text-gray-700">Harga Jual</label>
                     <input type="number" name="harga_jual" value="{{ $produk->harga_jual }}"
                         class="w-full border rounded px-3 py-2 focus:border-green-500 focus:ring focus:ring-green-400 focus:ring-opacity-50"
                         required>
                 </div>
             </div>

             {{-- Stok --}}
             <div class="grid grid-cols-2 gap-4">
                 <div>
                     <label class="block text-sm font-medium text-gray-700">Stok Saat Ini</label>
                     <input type="number" name="realstok"
                         class="w-full border rounded px-3 py-2 focus:border-green-500 focus:ring focus:ring-green-400 focus:ring-opacity-50"
                         value="{{ old('realstok', $produk->realstok) }}" min="0" required>
                 </div>
                 <div>
                     <label class="block text-sm font-medium text-gray-700">Stok Minimum</label>
                     <input type="number" name="stok"
                         class="w-full border rounded px-3 py-2 focus:border-green-500 focus:ring focus:ring-green-400 focus:ring-opacity-50"
                         value="{{ $produk->stok }}" min="0" required>
                 </div>
             </div>

             {{-- Deskripsi --}}
             <div>
                <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                <textarea name="deskripsi"
                          rows="4"
                          class="w-full border rounded px-3 py-2 focus:border-green-500 focus:ring focus:ring-green-400 focus:ring-opacity-50">{{ $produk->deskripsi }}</textarea>
            </div>


             {{-- Tombol --}}
             <div class="pt-4">
                 <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow">
                     Perbarui
                 </button>
                 <a href="{{ route('admin.produk.index') }}" class="ml-2 text-sm text-gray-600 hover:underline">Kembali</a>
             </div>
         </form>
     </div>
 @endsection
