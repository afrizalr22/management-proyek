<div class="space-y-6">

    {{-- Header --}}
    <x-ui.page-header
        title="Berita Acara Penyelesaian Pekerjaan"
        description="Kelola dokumen penyelesaian pekerjaan dan BAPP bertanda tangan."
    />

    {{-- Notifikasi --}}
    @if (session('bappSuccess'))
        <div
            class="flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700"
            role="status"
        >
            <svg
                class="h-5 w-5 shrink-0"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="1.8"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="m9 12 2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
                />
            </svg>

            {{ session('bappSuccess') }}
        </div>
    @endif

    @error('project')
        <div
            class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700"
            role="alert"
        >
            {{ $message }}
        </div>
    @enderror

    {{-- Statistik --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <x-ui.info-card>
            <div class="flex items-start justify-between gap-3 p-5">
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Total Project Selesai
                    </p>

                    <p class="mt-2 text-3xl font-bold text-gray-900">
                        {{ $statistics['total'] }}
                    </p>
                </div>

                <div class="rounded-xl bg-blue-50 p-3 text-blue-600">
                    <svg
                        class="h-6 w-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M3 7h18v13H3zM8 7V4h8v3M3 12h18"
                        />
                    </svg>
                </div>
            </div>
        </x-ui.info-card>

        <x-ui.info-card>
            <div class="flex items-start justify-between gap-3 p-5">
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Belum Dibuat
                    </p>

                    <p class="mt-2 text-3xl font-bold text-gray-900">
                        {{ $statistics['not_created'] }}
                    </p>
                </div>

                <div class="rounded-xl bg-gray-100 p-3 text-gray-600">
                    <svg
                        class="h-6 w-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8zm0 0v6h6M12 12v6m-3-3h6"
                        />
                    </svg>
                </div>
            </div>
        </x-ui.info-card>

        <x-ui.info-card>
            <div class="flex items-start justify-between gap-3 p-5">
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Menunggu Tanda Tangan
                    </p>

                    <p class="mt-2 text-3xl font-bold text-gray-900">
                        {{ $statistics['waiting_signature'] }}
                    </p>
                </div>

                <div class="rounded-xl bg-amber-50 p-3 text-amber-600">
                    <svg
                        class="h-6 w-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <circle cx="12" cy="12" r="9" />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 7v5l3 2"
                        />
                    </svg>
                </div>
            </div>
        </x-ui.info-card>

        <x-ui.info-card>
            <div class="flex items-start justify-between gap-3 p-5">
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Dokumen Lengkap
                    </p>

                    <p class="mt-2 text-3xl font-bold text-gray-900">
                        {{ $statistics['signed'] }}
                    </p>
                </div>

                <div class="rounded-xl bg-green-50 p-3 text-green-600">
                    <svg
                        class="h-6 w-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="m9 12 2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
                        />
                    </svg>
                </div>
            </div>
        </x-ui.info-card>

    </div>

    {{-- Pencarian dan Filter --}}
    <x-ui.info-card>
        <div class="flex flex-col gap-3 p-4 lg:flex-row lg:items-center">

            <div class="relative min-w-0 flex-1">
                <svg
                    class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="1.8"
                >
                    <circle cx="11" cy="11" r="7" />

                    <path
                        stroke-linecap="round"
                        d="m16 16 4 4"
                    />
                </svg>

                <input
                    type="search"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Cari Project, Client, atau nomor BAPP..."
                    aria-label="Cari BAPP"
                    class="w-full rounded-xl border-gray-300 py-3 pl-12 pr-4 text-sm focus:border-blue-500 focus:ring-blue-500"
                >
            </div>

            <div class="w-full lg:w-64">
                <x-ui.select
                    wire:model.live="statusFilter"
                    aria-label="Filter status BAPP"
                >
                    <option value="">
                        Semua Status
                    </option>

                    <option value="not_created">
                        Belum Dibuat
                    </option>

                    <option value="waiting_signature">
                        Menunggu Tanda Tangan
                    </option>

                    <option value="signed">
                        Dokumen Lengkap
                    </option>
                </x-ui.select>
            </div>

            @if ($search !== '' || $statusFilter !== '')
                <button
                    type="button"
                    wire:click="resetFilters"
                    class="rounded-xl border border-gray-300 px-4 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-50"
                >
                    Reset Filter
                </button>
            @endif

        </div>
    </x-ui.info-card>

    {{-- Informasi Daftar --}}
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div>
            <h2 class="text-lg font-bold text-gray-800">
                Daftar BAPP
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                {{ $projects->total() }} Project ditemukan.
            </p>
        </div>

        <span
            wire:loading
            wire:target="search,statusFilter,resetFilters"
            class="text-sm text-blue-600"
        >
            Memuat data...
        </span>
    </div>

    {{-- Daftar Project --}}
    <div class="space-y-4">

        @forelse ($projects as $project)

            @php
                $report = $project->workCompletionReport;

                $hasSigned = $report
                    && filled($report->signed_pdf_path)
                    && $report->signed_pdf_uploaded_at;

                $hasStoredPath = $report
                    && filled($report->signed_pdf_path);
            @endphp

            <div wire:key="bapp-project-{{ $project->id }}">

                <x-ui.info-card>

                    {{-- Header Project --}}
                    <div class="flex flex-col gap-4 border-b border-gray-100 p-5 sm:flex-row sm:items-start sm:justify-between sm:p-6">

                        <div class="flex min-w-0 items-start gap-4">

                            <div class="shrink-0 rounded-xl bg-blue-50 p-3 text-blue-600">
                                <svg
                                    class="h-6 w-6"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M3 21h18M5 21V5h14v16M9 9h1m4 0h1m-6 4h1m4 0h1m-3 8v-4"
                                    />
                                </svg>
                            </div>

                            <div class="min-w-0">
                                <h3 class="break-words text-lg font-bold text-gray-900">
                                    {{ $project->project_name }}
                                </h3>

                                <p class="mt-1 text-sm font-medium text-gray-500">
                                    {{ $project->project_code }}
                                </p>

                                <p class="mt-1 break-words text-sm text-gray-500">
                                    {{ $project->client?->company_name ?? '-' }}
                                </p>
                            </div>

                        </div>

                        <div class="shrink-0">
                            @if (!$report)

                                <span class="inline-flex rounded-full bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-600">
                                    Belum Dibuat
                                </span>

                            @elseif ($hasSigned)

                                <span class="inline-flex rounded-full bg-green-100 px-3 py-1.5 text-xs font-semibold text-green-700">
                                    Dokumen Lengkap
                                </span>

                            @else

                                <span class="inline-flex rounded-full bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-700">
                                    Menunggu Tanda Tangan
                                </span>

                            @endif
                        </div>

                    </div>

                    {{-- Isi Card --}}
                    <div class="space-y-5 p-5 sm:p-6">

                        @if ($report)

                            {{-- Informasi BAPP --}}
                            <dl class="grid grid-cols-1 gap-4 rounded-xl bg-gray-50 p-4 sm:grid-cols-3">

                                <div>
                                    <dt class="text-xs font-medium text-gray-500">
                                        Nomor BAPP
                                    </dt>

                                    <dd class="mt-1 break-words text-sm font-semibold text-gray-800">
                                        {{ $report->report_number }}
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-xs font-medium text-gray-500">
                                        Tanggal BAPP
                                    </dt>

                                    <dd class="mt-1 text-sm font-semibold text-gray-800">
                                        {{ $report->report_date?->translatedFormat('d F Y') ?? '-' }}
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-xs font-medium text-gray-500">
                                        Lokasi Project
                                    </dt>

                                    <dd class="mt-1 break-words text-sm font-semibold text-gray-800">
                                        {{ $project->location ?: '-' }}
                                    </dd>
                                </div>

                            </dl>

                            {{-- Dokumen --}}
                            <div class="grid grid-cols-1 gap-4 xl:grid-cols-2">

                                {{-- BAPP Original --}}
                                <div class="flex flex-col gap-4 rounded-xl border border-gray-200 p-4">

                                    <div class="flex items-start gap-3">

                                        <div class="shrink-0 rounded-xl bg-blue-50 p-3 text-blue-600">
                                            <svg
                                                class="h-7 w-7"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                                stroke-width="1.7"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8zm0 0v6h6M8 13h8m-8 4h8"
                                                />
                                            </svg>
                                        </div>

                                        <div>
                                            <h4 class="font-semibold text-gray-800">
                                                BAPP Original
                                            </h4>

                                            <p class="mt-1 text-xs leading-relaxed text-gray-500">
                                                Dokumen PDF yang dihasilkan oleh sistem.
                                            </p>
                                        </div>

                                    </div>

                                    <div class="mt-auto grid grid-cols-2 gap-2">

                                        <a
                                            href="{{ route('owner.work-completion-reports.pdf', [
                                                'report' => $report,
                                                'mode' => 'preview',
                                            ]) }}"
                                            target="_blank"
                                            rel="noopener"
                                            class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl border border-gray-300 px-3 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50"
                                        >
                                            <svg
                                                class="h-4 w-4"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7S2 12 2 12Z"
                                                />

                                                <circle cx="12" cy="12" r="3" />
                                            </svg>

                                            Lihat
                                        </a>

                                        <a
                                            href="{{ route('owner.work-completion-reports.pdf', [
                                                'report' => $report,
                                                'mode' => 'download',
                                            ]) }}"
                                            class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl border border-gray-300 px-3 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50"
                                        >
                                            <svg
                                                class="h-4 w-4"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M12 3v12m-5-5 5 5 5-5M4 17v4h16v-4"
                                                />
                                            </svg>

                                            Unduh
                                        </a>

                                    </div>

                                </div>

                                {{-- BAPP Bertanda Tangan --}}
                                <div class="flex flex-col gap-4 rounded-xl border border-gray-200 p-4">

                                    <div class="flex items-start gap-3">

                                        <div @class([
                                            'shrink-0 rounded-xl p-3',
                                            'bg-green-50 text-green-600' => $hasSigned,
                                            'bg-amber-50 text-amber-600' => !$hasSigned,
                                        ])>
                                            <svg
                                                class="h-7 w-7"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                                stroke-width="1.7"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8zm0 0v6h6m-11 7 2 2 4-4"
                                                />
                                            </svg>
                                        </div>

                                        <div>
                                            <h4 class="font-semibold text-gray-800">
                                                BAPP Bertanda Tangan
                                            </h4>

                                            @if ($hasSigned)
                                                <p class="mt-1 text-xs text-gray-500">
                                                    Diunggah:
                                                    {{ $report->signed_pdf_uploaded_at->translatedFormat('d M Y, H:i') }}
                                                </p>
                                            @else
                                                <p class="mt-1 text-xs leading-relaxed text-gray-500">
                                                    Dokumen yang telah ditandatangani Client.
                                                </p>
                                            @endif
                                        </div>

                                    </div>

                                    @if ($hasSigned)

                                        <div class="mt-auto grid grid-cols-2 gap-2">

                                            <a
                                                href="{{ route('owner.work-completion-reports.signed-pdf', [
                                                    'report' => $report,
                                                    'mode' => 'preview',
                                                ]) }}"
                                                target="_blank"
                                                rel="noopener"
                                                class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl border border-gray-300 px-3 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50"
                                            >
                                                <svg
                                                    class="h-4 w-4"
                                                    fill="none"
                                                    viewBox="0 0 24 24"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7S2 12 2 12Z"
                                                    />

                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>

                                                Lihat
                                            </a>

                                            <a
                                                href="{{ route('owner.work-completion-reports.signed-pdf', [
                                                    'report' => $report,
                                                    'mode' => 'download',
                                                ]) }}"
                                                class="inline-flex min-h-10 items-center justify-center gap-2 rounded-xl bg-blue-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-blue-700"
                                            >
                                                <svg
                                                    class="h-4 w-4"
                                                    fill="none"
                                                    viewBox="0 0 24 24"
                                                    stroke="currentColor"
                                                    stroke-width="1.8"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M12 3v12m-5-5 5 5 5-5M4 17v4h16v-4"
                                                    />
                                                </svg>

                                                Unduh
                                            </a>

                                        </div>

                                    @elseif ($hasStoredPath)

                                        <div class="rounded-xl bg-amber-50 p-3 text-xs text-amber-700">
                                            Metadata dokumen belum lengkap.
                                            Hubungi pengelola sistem untuk pemeriksaan.
                                        </div>

                                    @else

                                        {{-- Form Upload --}}
<div class="space-y-4">

    <div class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-4">

        <label
            for="signed-bapp-{{ $report->id }}"
            class="mb-3 block text-sm font-semibold text-gray-700"
        >
            Pilih BAPP Bertanda Tangan
        </label>

        <input
            id="signed-bapp-{{ $report->id }}"
            type="file"
            accept=".pdf,application/pdf"
            wire:model="signedFiles.{{ $report->id }}"
            class="block w-full cursor-pointer rounded-lg border border-gray-300 bg-white text-sm text-gray-600
                file:mr-4
                file:cursor-pointer
                file:border-0
                file:border-r
                file:border-gray-200
                file:bg-gray-100
                file:px-4
                file:py-3
                file:text-sm
                file:font-semibold
                file:text-gray-700
                hover:file:bg-gray-200"
        >

        <p class="mt-2 text-xs text-gray-500">
            Format PDF dengan ukuran maksimal 5 MB.
        </p>

        @error("signedFiles.{$report->id}")
            <p
                class="mt-2 text-sm text-red-600"
                role="alert"
            >
                {{ $message }}
            </p>
        @enderror

        <div
            wire:loading
            wire:target="signedFiles.{{ $report->id }}"
            class="mt-3 text-sm font-medium text-blue-600"
        >
            Memuat file PDF...
        </div>

    </div>

    <button
        type="button"
        wire:click="uploadSignedReport({{ $report->id }})"
        wire:loading.attr="disabled"
        wire:target="signedFiles.{{ $report->id }},uploadSignedReport"
        class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60"
    >

        <span
            wire:loading.remove
            wire:target="uploadSignedReport"
        >
            Unggah Dokumen
        </span>

        <span
            wire:loading
            wire:target="uploadSignedReport"
        >
            Menyimpan dokumen...
        </span>

    </button>

</div>

                                    @endif

                                </div>

                            </div>

                            {{-- Informasi Tahapan --}}
                            @if ($hasSigned)
                                <div class="flex items-start gap-2 text-sm text-green-700">
                                    <svg
                                        class="mt-0.5 h-5 w-5 shrink-0"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="m9 12 2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
                                        />
                                    </svg>

                                    <p>
                                        BAPP bertanda tangan tercatat.
                                        Persyaratan dokumen Invoice telah
                                        dipenuhi jika file masih tersedia.
                                    </p>
                                </div>
                            @endif

                        @else

                            {{-- Belum Memiliki BAPP --}}
                            <div class="flex flex-col gap-4 rounded-xl border border-dashed border-gray-300 bg-gray-50 p-5 sm:flex-row sm:items-center sm:justify-between">

                                <div>
                                    <h4 class="font-semibold text-gray-800">
                                        BAPP belum dibuat
                                    </h4>

                                    <p class="mt-1 text-sm leading-relaxed text-gray-500">
                                        Project telah selesai dan siap dibuatkan
                                        dokumen penyelesaian pekerjaan.
                                    </p>
                                </div>

                                <button
                                    type="button"
                                    wire:click="createReport({{ $project->id }})"
                                    wire:loading.attr="disabled"
                                    wire:target="createReport"
                                    class="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 disabled:opacity-60"
                                >
                                    <svg
                                        class="h-5 w-5"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            d="M12 5v14M5 12h14"
                                        />
                                    </svg>

                                    <span
                                        wire:loading.remove
                                        wire:target="createReport({{ $project->id }})"
                                    >
                                        Buat BAPP
                                    </span>

                                    <span
                                        wire:loading
                                        wire:target="createReport({{ $project->id }})"
                                    >
                                        Membuat...
                                    </span>
                                </button>

                            </div>

                        @endif

                    </div>

                </x-ui.info-card>

            </div>

        @empty

            <x-ui.info-card>
                <div class="flex flex-col items-center px-6 py-14 text-center">

                    <div class="rounded-full bg-gray-100 p-4 text-gray-400">
                        <svg
                            class="h-9 w-9"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.5"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8zm0 0v6h6M8 13h8m-8 4h5"
                            />
                        </svg>
                    </div>

                    <h3 class="mt-4 text-lg font-bold text-gray-800">
                        Tidak ada Project ditemukan
                    </h3>

                    <p class="mt-2 max-w-sm text-sm text-gray-500">
                        @if ($search !== '' || $statusFilter !== '')
                            Tidak ada Project yang sesuai dengan
                            pencarian atau filter Anda.
                        @else
                            Project yang sudah selesai akan
                            ditampilkan pada halaman ini.
                        @endif
                    </p>

                    @if ($search !== '' || $statusFilter !== '')
                        <button
                            type="button"
                            wire:click="resetFilters"
                            class="mt-5 rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50"
                        >
                            Reset Filter
                        </button>
                    @endif

                </div>
            </x-ui.info-card>

        @endforelse

    </div>

    {{-- Pagination --}}
    @if ($projects->hasPages())
        <div class="pt-2">
            {{ $projects->links() }}
        </div>
    @endif

</div>