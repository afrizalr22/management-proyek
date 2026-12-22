
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <a
                href="{{ route('pekerja.schedule.index') }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 transition hover:text-blue-600"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m15 18-6-6 6-6"/>
                </svg>
                Kembali ke Jadwal
            </a>

            <h1 class="mt-3 text-2xl font-bold tracking-tight text-gray-900">
                Detail Jadwal Pekerjaan
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Informasi lengkap proyek dan tugas yang diberikan kepada Anda.
            </p>
        </div>

        <span class="inline-flex w-fit items-center gap-2 rounded-full bg-emerald-50 px-4 py-2 text-xs font-semibold text-emerald-700">
            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
            Penempatan Aktif
        </span>
    </div>

    {{-- Informasi Utama Proyek --}}
    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="bg-gradient-to-r from-blue-700 to-blue-600 px-5 py-6 text-white sm:px-7">
            <p class="text-xs font-semibold uppercase tracking-wider text-blue-100">
                Informasi Proyek
            </p>

            <h2 class="mt-2 text-xl font-bold sm:text-2xl">
                {{ $project->project_name }}
            </h2>

            <div class="mt-3 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-blue-100">

                <span class="inline-flex items-center gap-2">
                    <svg class="h-4 w-4" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 0 1 1 1v13H4V6a1 1 0 0 1 1-1Z"/>
                    </svg>
                    {{ $project->project_code ?: 'Kode belum tersedia' }}
                </span>

                <span class="inline-flex items-center gap-2">
                    <svg class="h-4 w-4" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 21s7-5.25 7-11a7 7 0 1 0-14 0c0 5.75 7 11 7 11Z"/>
                        <circle cx="12" cy="10" r="2.5"/>
                    </svg>
                    {{ $project->location ?: 'Lokasi belum ditentukan' }}
                </span>

            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2 sm:p-6">

            {{-- Periode Penempatan --}}
            <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
                <div class="flex items-center gap-2 text-blue-700">
                    <svg class="h-5 w-5" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="4" width="18" height="17" rx="2"/>
                        <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                    </svg>

                    <p class="text-xs font-bold uppercase tracking-wide">
                        Periode Penempatan Anda
                    </p>
                </div>

                <p class="mt-4 text-sm font-bold text-blue-900">
                    {{ $assignment->scheduled_start_date
                        ? $assignment->scheduled_start_date->translatedFormat('d F Y')
                        : ($project->start_date
                            ? $project->start_date->translatedFormat('d F Y')
                            : 'Belum ditentukan') }}
                </p>

                <p class="mt-1 text-xs text-blue-700">
                    sampai
                    {{ $assignment->scheduled_end_date
                        ? $assignment->scheduled_end_date->translatedFormat('d F Y')
                        : ($project->end_date
                            ? $project->end_date->translatedFormat('d F Y')
                            : 'Belum ditentukan') }}
                </p>
            </div>

            {{-- Periode Proyek --}}
            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                <div class="flex items-center gap-2 text-gray-600">
                    <svg class="h-5 w-5" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8v4l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                    </svg>

                    <p class="text-xs font-bold uppercase tracking-wide">
                        Periode Proyek
                    </p>
                </div>

                <p class="mt-4 text-sm font-bold text-gray-900">
                    {{ $project->start_date
                        ? $project->start_date->translatedFormat('d F Y')
                        : 'Belum ditentukan' }}
                </p>

                <p class="mt-1 text-xs text-gray-500">
                    sampai
                    {{ $project->end_date
                        ? $project->end_date->translatedFormat('d F Y')
                        : 'Belum ditentukan' }}
                </p>
            </div>

        </div>
    </section>

    {{-- Informasi Penanggung Jawab --}}
    <section class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">

        <h2 class="text-base font-bold text-gray-900">
            Informasi Penanggung Jawab
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Informasi mandor yang bertanggung jawab atas proyek ini.
        </p>

        <div class="mt-5 flex items-center gap-4 rounded-xl bg-gray-50 p-4">

            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-700">
                <svg class="h-6 w-6" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M20 21a8 8 0 0 0-16 0m8-10a5 5 0 1 0 0-10 5 5 0 0 0 0 10Z"/>
                </svg>
            </div>

            <div class="min-w-0">
                <p class="text-xs text-gray-500">
                    Mandor Proyek
                </p>

                <p class="mt-1 font-bold text-gray-900">
                    {{ $project->mandor?->name ?? 'Belum ditentukan' }}
                </p>
            </div>

        </div>
    </section>

    {{-- Daftar Tugas --}}
    <section class="rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-gray-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">

            <div>
                <h2 class="text-lg font-bold text-gray-900">
                    Daftar Tugas Saya
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Seluruh tugas yang diberikan kepada Anda dalam proyek ini.
                </p>
            </div>

            <span class="inline-flex w-fit items-center rounded-full bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-700">
                {{ $tasks->count() }} Tugas
            </span>

        </div>

        <div class="space-y-4 p-5 sm:p-6">

            @forelse ($tasks as $index => $task)

                @php
                    $taskStatus = strtolower((string) $task->status);

                    $statusLabel = match ($taskStatus) {
                        'assigned' => 'Ditugaskan',
                        'pending', 'todo' => 'Belum Dimulai',
                        'in_progress', 'on_progress' => 'Sedang Berjalan',
                        'submitted' => 'Menunggu Pemeriksaan',
                        'revision' => 'Perlu Revisi',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                        default => ucfirst(str_replace('_', ' ', $taskStatus ?: 'Belum ditentukan')),
                    };

                    $statusClass = match ($taskStatus) {
                        'completed' => 'bg-emerald-50 text-emerald-700',
                        'in_progress', 'on_progress' => 'bg-blue-50 text-blue-700',
                        'submitted' => 'bg-violet-50 text-violet-700',
                        'revision' => 'bg-amber-50 text-amber-700',
                        'cancelled' => 'bg-red-50 text-red-700',
                        default => 'bg-gray-100 text-gray-600',
                    };

                    $priorityLabel = match ($task->priority) {
                        'high' => 'Tinggi',
                        'medium' => 'Sedang',
                        'low' => 'Rendah',
                        default => $task->priority
                            ? ucfirst($task->priority)
                            : 'Tidak ditentukan',
                    };

                    $priorityClass = match ($task->priority) {
                        'high' => 'bg-red-50 text-red-700',
                        'medium' => 'bg-amber-50 text-amber-700',
                        'low' => 'bg-emerald-50 text-emerald-700',
                        default => 'bg-gray-100 text-gray-600',
                    };

                    $progress = max(0, min(100, (int) ($task->progress ?? 0)));
                @endphp

                <article class="rounded-xl border border-gray-200 p-4 transition hover:border-blue-200 hover:shadow-sm sm:p-5">

                    {{-- Task Header --}}
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">

                        <div class="min-w-0">

                            <div class="flex flex-wrap items-center gap-2">

                                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-blue-50 text-xs font-bold text-blue-700">
                                    {{ sprintf('%02d', $index + 1) }}
                                </span>

                                <h3 class="text-base font-bold text-gray-900">
                                    {{ ucfirst($task->title) }}
                                </h3>

                            </div>

                            <p class="mt-2 text-xs text-gray-500">
                                {{ $task->task_code ?: 'Kode tugas belum tersedia' }}
                            </p>

                        </div>

                        <span class="inline-flex w-fit items-center rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                            {{ $statusLabel }}
                        </span>

                    </div>

                    {{-- Description --}}
                    <div class="mt-4">

                        <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                            Deskripsi Pekerjaan
                        </p>

                        <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-gray-700">
                            {{ $task->description ?: 'Tidak ada deskripsi pekerjaan.' }}
                        </p>

                    </div>

                    {{-- Task Information --}}
                    <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">

                        <div class="rounded-lg bg-gray-50 p-3">
                            <p class="text-xs text-gray-500">
                                Prioritas
                            </p>

                            <span class="mt-2 inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $priorityClass }}">
                                {{ $priorityLabel }}
                            </span>
                        </div>

                        <div class="rounded-lg bg-gray-50 p-3">
                            <p class="text-xs text-gray-500">
                                Mulai Tugas
                            </p>

                            <p class="mt-2 text-sm font-semibold text-gray-900">
                                {{ $task->start_at
                                    ? $task->start_at->translatedFormat('d F Y')
                                    : 'Belum ditentukan' }}
                            </p>
                        </div>

                        <div class="rounded-lg bg-gray-50 p-3">
                            <p class="text-xs text-gray-500">
                                Tenggat Tugas
                            </p>

                            <p class="mt-2 text-sm font-semibold text-gray-900">
                                {{ $task->due_at
                                    ? $task->due_at->translatedFormat('d F Y')
                                    : 'Belum ditentukan' }}
                            </p>
                        </div>

                    </div>

                    {{-- Progress --}}
                    <div class="mt-5">

                        <div class="flex items-center justify-between">
                            <p class="text-xs font-semibold text-gray-600">
                                Progres Pekerjaan
                            </p>

                            <p class="text-sm font-bold text-gray-900">
                                {{ $progress }}%
                            </p>
                        </div>

                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-gray-100">
                            <div
                                class="h-full rounded-full bg-blue-600 transition-all duration-300"
                                style="--progress: {{ $progress }}%; width: var(--progress);"
                            ></div>
                        </div>

                    </div>

                    {{-- Task Mandor --}}
                    <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-gray-100 pt-4">

                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            <svg class="h-4 w-4 text-gray-400" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20 21a8 8 0 0 0-16 0m8-10a5 5 0 1 0 0-10 5 5 0 0 0 0 10Z"/>
                            </svg>

                            <span>
                                Mandor:
                                <span class="font-semibold text-gray-900">
                                    {{ $task->mandor?->name ?? $project->mandor?->name ?? 'Belum ditentukan' }}
                                </span>
                            </span>
                        </div>

                        @if ($task->location)
                            <span class="text-xs text-gray-500">
                                Lokasi: {{ $task->location }}
                            </span>
                        @endif

                    </div>
                </article>
            @empty
                <div class="py-12 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-100">
                        <svg class="h-7 w-7 text-gray-400" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.7">
                            <rect x="3" y="4" width="18" height="17" rx="2"/>
                            <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                        </svg>
                    </div>

                    <h3 class="mt-4 font-semibold text-gray-900">
                        Belum Ada Tugas
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Belum ada tugas yang diberikan kepada Anda dalam proyek ini.
                    </p>

                </div>

            @endforelse

        </div>
    </section>

    {{-- Footer --}}
    <div class="flex justify-start">
        <a
            href="{{ route('pekerja.schedule.index') }}"
            class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m15 18-6-6 6-6"/>
            </svg>
            Kembali ke Jadwal
        </a>
    </div>

</div>
