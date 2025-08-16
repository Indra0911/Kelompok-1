@extends('layout.app')

@section('content')
    <div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
        <h2 class="text-xl font-bold mb-4">Pengaturan Aplikasi</h2>

        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="font-bold mb-4 block text-center">Logo Aplikasi</label>
                <div class="flex flex-col items-center">
                    @php
                        $logoPath = \App\Models\Setting::get('app_logo')
                            ? asset('storage/' . \App\Models\Setting::get('app_logo'))
                            : asset('default-logo.png');
                    @endphp

                    <!-- Preview logo -->
                    <img id="logoPreview" src="{{ $logoPath }}" alt="Logo"
                        class="w-60 h-60 object-cover rounded-full border mb-5">

                    <!-- Input file -->
                    <input type="file" name="app_logo" id="app_logo" class="mb-3 rounded w-full" accept="image/*">
                    <small class="text-gray-500">Max 2MB</small>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium">Nama Aplikasi</label>
                <input type="text" name="app_name" value="{{ $settings['app_name'] }}"
                    class="w-full mt-1 p-2 border rounded">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium">Nama Perusahaan</label>
                <input type="text" name="company_name" value="{{ $settings['company_name'] }}"
                    class="w-full mt-1 p-2 border rounded">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium">Email Kontak</label>
                <input type="email" name="contact_email" value="{{ $settings['contact_email'] }}"
                    class="w-full mt-1 p-2 border rounded">
            </div>

            <div class="flex justify-end items-center space-x-4 mt-4">
                <a href="{{ url()->previous() }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Simpan
                </button>
            </div>

        </form>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.getElementById('app_logo').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                document.getElementById('logoPreview').src = URL.createObjectURL(file);
            }
        });
    });
</script>
@endpush
