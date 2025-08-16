@extends('layout.app')

@section('content')
<div class="max-w-xl mx-auto p-8 bg-white rounded-lg shadow-lg ring-1 ring-gray-200">
    <h1 class="text-3xl font-extrabold mb-8 text-gray-900">Tambah Transaksi Stok</h1>

    {{-- Notifikasi error --}}
    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-300 rounded-md text-red-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li class="text-sm">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('manajer.transaksi.store') }}" method="POST" id="formTransaksi" class="space-y-6">
        @csrf

        {{-- Produk --}}
        <div>
            <label for="produk_id" class="block mb-2 font-semibold text-gray-700">Produk</label>
            <select name="produk_id" id="produk_id" required
                class="w-full rounded-md border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                <option value="" disabled selected>-- Pilih Produk --</option>
                @foreach ($produk as $pr)
                    <option value="{{ $pr->id }}" data-stok="{{ $pr->realstok ?? 0 }}">
                        {{ $pr->nama }} (Stok: {{ $pr->realstok ?? 0 }})
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Jenis Transaksi --}}
        <div>
            <label for="jenis_transaksi" class="block mb-2 font-semibold text-gray-700">Jenis Transaksi</label>
            <select name="jenis_transaksi" id="jenis_transaksi" required
                class="w-full rounded-md border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                <option value="" disabled selected>-- Pilih Jenis Transaksi --</option>
                <option value="masuk">Masuk</option>
                <option value="keluar">Keluar</option>
            </select>
        </div>

        {{-- Supplier --}}
        <div id="divSupplier" style="display:none;">
            <label for="supplier_id" class="block mb-2 font-semibold text-gray-700">Supplier</label>
            <select name="supplier_id" id="supplier_id"
                class="w-full rounded-md border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                <option value="" disabled selected>-- Pilih Supplier --</option>
                @foreach ($supplier as $sup)
                    <option value="{{ $sup->id }}">{{ $sup->nama }}</option>
                @endforeach
            </select>
        </div>

        {{-- Tujuan --}}
        <div id="divTujuan" style="display:none;">
            <label for="tujuan" class="block mb-2 font-semibold text-gray-700">Tujuan</label>
            <input type="text" name="tujuan" id="tujuan" placeholder="Masukkan tujuan keluar"
                class="w-full rounded-md border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
        </div>

        {{-- Jumlah --}}
        <div>
            <label for="jumlah" class="block mb-2 font-semibold text-gray-700">Jumlah</label>
            <input type="number" name="jumlah" id="jumlah" min="1" required
                class="w-full rounded-md border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
            <p id="errorJumlah" class="text-red-600 mt-2 text-sm hidden">Jumlah keluar tidak boleh melebihi stok produk!</p>
        </div>

        {{-- Tanggal Transaksi --}}
        <div>
            <label for="tanggal_transaksi" class="block mb-2 font-semibold text-gray-700">Tanggal Transaksi</label>
            <input type="date" name="tanggal_transaksi" id="tanggal_transaksi" required
                class="w-full rounded-md border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
        </div>

        {{-- Keterangan --}}
        <div>
            <label for="keterangan" class="block mb-2 font-semibold text-gray-700">Keterangan (opsional)</label>
            <textarea name="keterangan" id="keterangan" rows="4"
                class="w-full rounded-md border border-gray-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition resize-y"></textarea>
        </div>

        <button type="submit"
            class="w-full bg-blue-600 text-white py-3 rounded-md font-semibold hover:bg-blue-700 transition">Simpan Transaksi</button>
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
        jumlahInput.value = '';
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
    produkSelect.addEventListener('change', () => {
        jumlahInput.value = '';
        errorJumlah.classList.add('hidden');
    });
    jumlahInput.addEventListener('input', validateJumlah);

    document.getElementById('formTransaksi').addEventListener('submit', function(e) {
        if (!validateJumlah()) {
            e.preventDefault();
        }
    });

    // Initialize form fields on page load
    toggleFields();
</script>
@endsection
