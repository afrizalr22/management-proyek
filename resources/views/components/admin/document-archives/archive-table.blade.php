@props(['records', 'section'])

@php
    [$title, $numberField, $routePrefix] = match ($section) {
        'uploads' => ['Dokumen Unggahan', 'title', 'admin.document-archives.'],
        'quotations' => ['Quotation', 'quotation_number', 'admin.document-archives.quotations.'],
        'bapp' => ['BAPP', 'report_number', 'admin.document-archives.bapp.'],
        'invoices' => ['Invoice', 'invoice_number', 'admin.document-archives.invoices.'],
    };
@endphp

<div class="space-y-4">
    <x-ui.info-card class="overflow-hidden">
        <div class="border-b border-gray-100 px-5 py-4">
            <h2 class="text-lg font-semibold text-gray-900">{{ $title }}</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-500">
                    <tr>
                        <th scope="col" class="px-5 py-4">No</th>
                        <th scope="col" class="px-5 py-4">Dokumen</th>
                        <th scope="col" class="px-5 py-4">Client</th>
                        <th scope="col" class="px-5 py-4">Project</th>
                        <th scope="col" class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($records as $document)
                        <tr wire:key="archive-{{ $section }}-{{ $document->id }}" class="hover:bg-gray-50">
                            <td class="px-5 py-4 text-gray-500">
                                {{ $records->firstItem() + $loop->index }}
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-gray-900">
                                    {{ $document->{$numberField} }}
                                </p>

                                @if ($section === 'uploads')
    <p class="mt-1 text-xs text-gray-500">
        {{ $document->category }} · {{ $document->original_name }}
    </p>
@elseif ($section === 'bapp')
    @php
        $hasSignedBapp = filled($document->signed_pdf_path)
            && filled($document->signed_pdf_uploaded_at)
            && \Illuminate\Support\Facades\Storage::disk('local')
                ->exists($document->signed_pdf_path);
    @endphp

    <p class="mt-1 text-xs text-gray-500">
        {{ $document->report_date?->format('d/m/Y') ?? '—' }}
    </p>

    <span @class([
        'mt-2 inline-flex rounded-full px-2.5 py-1 text-xs font-semibold',
        'bg-green-50 text-green-700' => $hasSignedBapp,
        'bg-amber-50 text-amber-700' => !$hasSignedBapp,
    ])>
        {{ $hasSignedBapp
            ? 'Sudah Ditandatangani'
            : 'BAPP Bertanda Tangan Belum Tersedia' }}
    </span>
@endif
                            </td>
                            <td class="px-5 py-4 text-gray-700">
    {{ match ($section) {
        'uploads' => $document->client?->company_name ?? '—',
        'bapp' => data_get($document->document_data, 'client_name')
            ?? $document->project?->client?->company_name
            ?? '—',
        default => $document->client_name ?? '—',
    } }}
</td>
                            <td class="px-5 py-4 text-gray-700">
    @if ($section === 'bapp')
        {{ data_get($document->document_data, 'project_name')
            ?? $document->project?->project_name
            ?? '—' }}
    @else
        {{ $document->project?->project_name ?? '—' }}
    @endif
</td>
                            <td class="px-5 py-4">
    @if ($section === 'bapp')
        <div class="space-y-3 whitespace-nowrap">
            <div>
                <p class="mb-1 text-right text-xs font-medium text-gray-500">
                    BAPP Original
                </p>

                <div class="flex items-center justify-end gap-2">
                    <a
                        href="{{ route($routePrefix.'pdf', [
                            'report' => $document->id,
                            'mode' => 'preview',
                        ]) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="rounded-lg bg-blue-50 px-3 py-2 font-semibold text-blue-700 hover:bg-blue-100"
                    >
                        Lihat PDF
                    </a>

                    <a
                        href="{{ route($routePrefix.'pdf', [
                            'report' => $document->id,
                            'mode' => 'download',
                        ]) }}"
                        class="rounded-lg border border-gray-200 px-3 py-2 font-semibold text-gray-700 hover:bg-gray-100"
                    >
                        Unduh
                    </a>
                </div>
            </div>

            @if ($hasSignedBapp)
                <div>
                    <p class="mb-1 text-right text-xs font-medium text-gray-500">
                        BAPP Bertanda Tangan
                    </p>

                    <div class="flex items-center justify-end gap-2">
                        <a
                            href="{{ route($routePrefix.'signed-pdf', [
                                'report' => $document->id,
                                'mode' => 'preview',
                            ]) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="rounded-lg bg-green-50 px-3 py-2 font-semibold text-green-700 hover:bg-green-100"
                        >
                            Lihat PDF
                        </a>

                        <a
                            href="{{ route($routePrefix.'signed-pdf', [
                                'report' => $document->id,
                                'mode' => 'download',
                            ]) }}"
                            class="rounded-lg border border-gray-200 px-3 py-2 font-semibold text-gray-700 hover:bg-gray-100"
                        >
                            Unduh
                        </a>
                    </div>
                </div>
            @endif
        </div>
    @else
        <div class="flex items-center justify-end gap-2 whitespace-nowrap">
            <a
                href="{{ route($routePrefix.'preview', $document->id) }}"
                target="_blank"
                rel="noopener noreferrer"
                class="rounded-lg bg-blue-50 px-3 py-2 font-semibold text-blue-700 hover:bg-blue-100"
            >
                Lihat PDF
            </a>

            <a
                href="{{ route($routePrefix.'download', $document->id) }}"
                class="rounded-lg border border-gray-200 px-3 py-2 font-semibold text-gray-700 hover:bg-gray-100"
            >
                Unduh
            </a>
        </div>
    @endif
</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-gray-500">
                                Tidak ada dokumen yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.info-card>

    @if ($records->hasPages())
        <div class="rounded-xl border border-gray-200 bg-white px-4 py-4">
            {{ $records->links() }}
        </div>
    @endif
</div>