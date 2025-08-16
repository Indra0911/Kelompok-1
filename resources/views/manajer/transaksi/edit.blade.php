{{-- resources/views/manajer/transaksi/edit.blade.php --}}
@extends('layout.app')

@section('content')
<div class="max-w-xl mx-auto p-6 bg-white rounded shadow">
    <h1 class="text-xl font-bold mb-6">Edit Transaksi Stok</h1>

    {{-- Notifikasi error dari backend --}}
    @if ($errors->any())
        <div class="mb-4 bg-red-100 text-red-800 p-3 rounded">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('manajer.transaksi.update', $transaksi->id) }}" method="POST" id="formTransaksi">
        @csrf
        @method('PUT')

        {{-- Produk --}}
        <div class="mb-4">
            <label for="produk_id" class="block font-semibold mb-1">Produk</label>
            <select name="produk_id" id="produk_id" class="w-full border rounded px-3 py-2" required>
                <option value="" disabled>-- Pilih Produk --</option>
                @foreach ($produk as $pr)
                    <option value="{{ $pr->id }}" data-stok="{{ $pr->realstok ?? 0 }}"
                        {{ $transaksi->produk_id == $pr->id ? 'selected' : '' }}>
                        {{ $pr->nama }} (Stok: {{ $pr->realstok ?? 0 }})
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Jenis Transaksi --}}
        <div class="mb-4">
            <label for="jenis_transaksi" class="block font-semibold mb-1">Jenis Transaksi</label>
            <select name="jenis_transaksi" id="jenis_transaksi" class="w-full border rounded px-3 py-2" required>
                <option value="" disabled>-- Pilih Jenis Transaksi --</option>
                <option value="masuk" {{ $transaksi->jenis_transaksi === 'masuk' ? 'selected' : '' }}>Masuk</option>
                <option value="keluar" {{ $transaksi->jenis_transaksi === 'keluar' ? 'selected' : '' }}>Keluar</option>
            </select>
        </div>

        {{-- Supplier --}}
        <div class="mb-4" id="divSupplier" style="display: {{ $transaksi->jenis_transaksi === 'masuk' ? 'block' : 'none' }};">
            <label for="supplier_id" class="block font-semibold mb-1">Supplier</label>
            <select name="supplier_id" id="supplier_id" class="w-full border rounded px-3 py-2">
                <option value="" disabled>-- Pilih Supplier --</option>
                @foreach ($supplier as $sup)
                    <option value="{{ $sup->id }}" {{ $transaksi->supplier_id == $sup->id ? 'selected' : '' }}>
                        {{ $sup->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Tujuan --}}
        <div class="mb-4" id="divTujuan" style="display: {{ $transaksi->jenis_transaksi === 'keluar' ? 'block' : 'none' }};">
            <label for="tujuan" class="block font-semibold mb-1">Tujuan</label>
            <input type="text" name="tujuan" id="tujuan" class="w-full border rounded px-3 py-2"
                value="{{ $transaksi->tujuan }}" placeholder="Masukkan tujuan keluar" />
        </div>

        {{-- Jumlah --}}
        <div class="mb-4">
            <label for="jumlah" class="block font-semibold mb-1">Jumlah</label>
            <input type="number" name="jumlah" id="jumlah" min="1" class="w-full border rounded px-3 py-2"
                value="{{ $transaksi->jumlah }}" required />
            <p id="errorJumlah" class="text-red-600 mt-1 hidden">Jumlah keluar tidak boleh melebihi stok produk!</p>
        </div>

        {{-- Tanggal Transaksi --}}
        <div class="mb-4">
            <label for="tanggal_transaksi" class="block font-semibold mb-1">Tanggal Transaksi</label>
            <input type="date" name="tanggal_transaksi" id="tanggal_transaksi" class="w-full border rounded px-3 py-2"
                value="{{ $transaksi->tanggal_transaksi }}" required />
        </div>

        {{-- Keterangan --}}
        <div class="mb-6">
            <label for="keterangan" class="block font-semibold mb-1">Keterangan (opsional)</label>
            <textarea name="keterangan" id="keterangan" rows="3" class="w-full border rounded px-3 py-2">{{ $transaksi->keterangan }}</textarea>
        </div>

        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">💾 Update Transaksi</button>
        <a href="{{ route('manajer.transaksi.index') }}" class="ml-2 text-gray-600 hover:underline">Batal</a>
    </form>
</div>

<script>
    const jenisSelect = document.getElementById('jenis_transaksi');
    const divSupplier = document.getElementById('divSupplier');
    const divTujuan = document.getElementById('divTujuan');
    const jumlahInput = document.getElementById('jumlah');
    const produkSelect = document.getElementById('produk_id');
    const errorJumlah = document.getElementById('errorJumlah');

    function toggleFields() {
        const jenis = jenisSelect.value;
        if (jenis === 'masuk') {
            divSupplier.style.display = 'block';
            divTujuan.style.display = 'none';
            document.getElementById('supplier_id').required = true;
            document.getElementById('tujuan').required = false;
            document.getElementById('tujuan').value = '';
        } else if (jenis === 'keluar') {
            divSupplier.style.display = 'none';
            divTujuan.style.display = 'block';
            document.getElementById('supplier_id').required = false;
            document.getElementById('supplier_id').value = '';
            document.getElementById('tujuan').required = true;
        } else {
            divSupplier.style.display = 'none';
            divTujuan.style.display = 'none';
            document.getElementById('supplier_id').required = false;
            document.getElementById('tujuan').required = false;
        }
        errorJumlah.classList.add('hidden');
        jumlahInput.value = jumlahInput.value; // tetap isi sebelumnya
    }

    function validateJumlah() {
        errorJumlah.classList.add('hidden');
        const jenis = jenisSelect.value;
        if (jenis !== 'keluar') return true;

        const stok = produkSelect.selectedOptions[0]?.dataset.stok ?? 0;
        const jumlah = parseInt(jumlahInput.value) || 0;

        if (jumlah > stok) {
            errorJumlah.classList.remove('hidden');
            return false;
        }
        return true;
    }

    jenisSelect.addEventListener('change', toggleFields);
    jumlahInput.addEventListener('input', validateJumlah);
    produkSelect.addEventListener('change', () => {
        jumlahInput.value = '';
        errorJumlah.classList.add('hidden');
    });

    document.getElementById('formTransaksi').addEventListener('submit', function(e) {
        if (!validateJumlah()) {
            e.preventDefault();
        }
    });

    // Inisialisasi form
    toggleFields();
</script>
@endsection
