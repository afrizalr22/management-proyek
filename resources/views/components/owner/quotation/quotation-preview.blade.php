@props(['mode' => 'create'])
<x-ui.info-card>
    <div class="p-4">
        <h2 class="text-sm font-semibold text-gray-900">
            Pratinjau PDF
        </h2>

        <p class="mt-1 text-sm leading-6 text-gray-500">
            @if ($mode === 'edit')
                Pratinjau PDF terbaru tersedia setelah perubahan disimpan.
            @else
                Pratinjau PDF dapat dibuka dari halaman Detail Quotation
                setelah penawaran disimpan sebagai Draft.
            @endif
        </p>
    </div>
</x-ui.info-card>