@switch($status)
    @case('Diterima')
        <span class="px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded">Diterima</span>
        @break
    @case('Dikeluarkan')
        <span class="px-2 py-1 text-xs font-semibold text-blue-700 bg-blue-100 rounded">Dikeluarkan</span>
        @break
    @case('Pending')
        <span class="px-2 py-1 text-xs font-semibold text-yellow-700 bg-yellow-100 rounded">Pending</span>
        @break
    @case('Ditolak')
        <span class="px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded">Ditolak</span>
        @break
    @default
        <span class="px-2 py-1 text-xs font-semibold text-gray-700 bg-gray-100 rounded">{{ $status }}</span>
@endswitch
