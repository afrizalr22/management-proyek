@props(['clients'])

@if ($clients->hasPages())
    <div class="rounded-xl border border-gray-200 bg-white px-4 py-4">
        {{ $clients->links() }}
    </div>
@elseif ($clients->total() > 0)
    <p class="px-2 text-sm text-gray-500">
        Menampilkan {{ $clients->firstItem() }} sampai {{ $clients->lastItem() }}
        dari {{ $clients->total() }} client
    </p>
@endif