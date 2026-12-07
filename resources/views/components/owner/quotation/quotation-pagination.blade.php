@props([
    'quotations',
])

@if ($quotations->hasPages())
    <div class="rounded-xl border border-gray-200 bg-white px-4 py-4">
        {{ $quotations->links() }}
    </div>
@elseif ($quotations->total() > 0)
    <p class="px-2 text-sm text-gray-500">
        Menampilkan
        <span class="font-medium text-gray-700">{{ $quotations->firstItem() }}</span>
        sampai
        <span class="font-medium text-gray-700">{{ $quotations->lastItem() }}</span>
        dari
        <span class="font-medium text-gray-700">{{ $quotations->total() }}</span>
        quotation
    </p>
@endif