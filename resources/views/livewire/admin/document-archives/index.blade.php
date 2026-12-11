<div class="space-y-6">
    <x-ui.page-header
        title="Arsip Dokumen"
        description="Simpan dan telusuri dokumen pendukung Client."
    />

    <nav class="flex flex-wrap items-center gap-2" aria-label="Navigasi Arsip Dokumen">
        @foreach ([
            'uploads' => ['Dokumen Unggahan', 'admin.document-archives.index'],
            'quotations' => ['Quotation', 'admin.document-archives.quotations.index'],
            'bapp' => ['BAPP', 'admin.document-archives.bapp.index'],
            'invoices' => ['Invoice', 'admin.document-archives.invoices.index'],
        ] as $key => [$label, $routeName])
            <a
                href="{{ route($routeName) }}"
                wire:navigate
                @if ($section === $key) aria-current="page" @endif
                @class([
                    'rounded-xl px-4 py-2 text-sm font-semibold',
                    'bg-blue-600 text-white' => $section === $key,
                    'border border-gray-200 bg-white text-gray-700' => $section !== $key,
                ])
            >
                {{ $label }}
            </a>
        @endforeach

        @if ($section === 'uploads')
            <a
                href="{{ route('admin.document-archives.upload') }}"
                wire:navigate
                class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white sm:ml-auto"
            >
                Unggah Dokumen
            </a>
        @endif
    </nav>

    @if ($section !== 'upload')
        <x-ui.info-card>
            <div class="p-4">
                <x-ui.search
                    wire:model.live.debounce.300ms="search"
                    aria-label="Cari dokumen"
                    :placeholder="$section === 'uploads'
                        ? 'Cari judul, nama file, Client, atau Project'
                        : 'Cari nomor dokumen, Client, atau Project'"
                />
            </div>
        </x-ui.info-card>
    @endif

    @if (session('archiveSuccess'))
        <p class="rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700" role="status">
            {{ session('archiveSuccess') }}
        </p>
    @endif

        @if ($section === 'upload')
        <x-admin.document-archives.archive-upload-form
            :clients="$clients"
            :projects="$projects"
            :client-id="$clientId"
        />
    @else
        <x-admin.document-archives.archive-table
            :section="$section"
            :records="match ($section) {
                'uploads' => $archives,
                'quotations' => $quotations,
                'bapp' => $bapps,
                'invoices' => $invoices,
            }"
        />
    @endif
</div>