@extends('layout.app')

@section('content')
<div class="p-6 bg-white rounded-lg shadow">
    <h2 class="text-xl font-bold mb-4">📜 Log Aktivitas Pengguna</h2>
    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm border border-gray-300 rounded-lg overflow-hidden">
            <thead class="bg-green-200 text-gray-800">
                <tr>
                    <th class="px-4 py-2 font-semibold border border-gray-300">User</th>
                    <th class="px-4 py-2 font-semibold border border-gray-300">Aktivitas</th>
                    <th class="px-4 py-2 font-semibold border border-gray-300">IP Address</th>
                    <th class="px-4 py-2 font-semibold border border-gray-300">User Agent</th>
                    <th class="px-4 py-2 font-semibold border border-gray-300">Waktu</th>
                </tr>
            </thead>
            <tbody id="log-aktivitas-body" class="divide-y divide-gray-200">
                @include('admin.aktivitas.partials', ['logs' => $logs])
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function loadLogAktivitas() {
        fetch("{{ route('partials.body') }}")
            .then(response => response.text())
            .then(html => {
                document.getElementById("log-aktivitas-body").innerHTML = html;
            })
            .catch(error => console.error('Gagal memuat log:', error));
    }

    // Refresh setiap 5 detik
    setInterval(loadLogAktivitas, 5000);
</script>
@endpush
