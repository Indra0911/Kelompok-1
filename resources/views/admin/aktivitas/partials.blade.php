@forelse ($logs as $log)
<tr class="">
    <td class="px-4 py-2">{{ $log->user->name ?? 'Tidak diketahui' }}</td>
    <td class="px-4 py-2">{{ $log->aktivitas }}</td>
    <td class="px-4 py-2">{{ $log->ip_address }}</td>
    <td class="px-4 py-2">{{ $log->user_agent }}</td>
    <td class="px-4 py-2">{{ $log->created_at->format('d-m-Y H:i') }}</td>
</tr>
@empty
<tr>
    <td colspan="5" class="text-center py-4 text-gray-500">Tidak ada log aktivitas.</td>
</tr>
@endforelse
