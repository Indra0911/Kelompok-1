@extends('layout.app') {{-- sesuaikan layout yang kamu pakai --}}

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-xl font-bold mb-4">Import PDF</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('pdf.import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label class="block mb-2">Pilih File PDF:</label>
        <input type="file" name="pdf_file" accept="application/pdf" required class="border p-2 w-full mb-4">

        <button type="submit"
                class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Upload & Import
        </button>
    </form>
</div>
@endsection
