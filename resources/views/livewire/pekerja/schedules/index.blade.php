<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                Jadwal Pekerjaan
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Informasi jadwal dan penempatan pekerjaan Anda.
            </p>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">
                Total Penempatan Aktif
            </p>
            <p class="mt-2 text-3xl font-bold text-gray-900">
                {{ $totalCount }}
            </p>
        </div>

        <div class="rounded-2xl border border-blue-100 bg-blue-50 p-5">
            <p class="text-sm font-medium text-blue-700">
                Pekerjaan Berlangsung
            </p>
            <p class="mt-2 text-3xl font-bold text-blue-800">
                {{ $ongoingCount }}
            </p>
        </div>

        <div class="rounded-2xl border border-amber-100 bg-amber-50 p-5">
            <p class="text-sm font-medium text-amber-700">
                Jadwal Mendatang
            </p>
            <p class="mt-2 text-3xl font-bold text-amber-800">
                {{ $upcomingCount }}
            </p>
        </div>
    </div>

    {{-- Daftar Jadwal --}}
    <section class="rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-100 px-5 py-5 sm:px-6">
            <h2 class="text-lg font-bold text-gray-900">
                Jadwal Pekerjaan Saya
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Seluruh penempatan pekerjaan yang masih aktif.
            </p>
        </div>

        <div class="space-y-4 p-5 sm:p-6">
            @forelse ($assignments as $assignment)
                @php
                    $start = \Carbon\Carbon::parse($assignment->schedule_start);
                    $end = $assignment->schedule_end
                        ? \Carbon\Carbon::parse($assignment->schedule_end)
                        : null;

                    $today = now()->startOfDay();

                    $isOngoing = $start->copy()->startOfDay()->lte($today)
                        && ($end === null || $end->copy()->startOfDay()->gte($today));

                    $isUpcoming = $start->copy()->startOfDay()->gt($today);
                @endphp

                <article class="rounded-xl border border-gray-200 p-4 transition hover:border-blue-300 hover:shadow-sm sm:p-5">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0">
                            <h3 class="text-base font-bold text-gray-900">
                                {{ $assignment->project->project_name }}
                            </h3>

                            <p class="mt-1 flex items-center gap-2 text-sm text-gray-500">
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 21s7-5.25 7-11a7 7 0 1 0-14 0c0 5.75 7 11 7 11Z"/>
                                    <circle cx="12" cy="10" r="2.5"/>
                                </svg>
                                {{ $assignment->project->location ?: 'Lokasi belum ditentukan' }}
                            </p>
                        </div>

                        @if ($isOngoing)
                            <span class="inline-flex w-fit items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                Berlangsung
                            </span>
                        @elseif ($isUpcoming)
                            <span class="inline-flex w-fit items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                                Akan Datang
                            </span>
                        @elseif ($end && $end->copy()->startOfDay()->lt($today))
                            <span class="inline-flex w-fit items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                Periode Berakhir
                            </span>
                        @else
                            <span class="inline-flex w-fit items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                Menunggu estimasi
                            </span>
                        @endif
                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="rounded-lg bg-blue-50 p-3">
                            <p class="text-xs font-semibold uppercase tracking-wide text-blue-600">
                                Periode Penempatan Anda
                            </p>
                            <p class="mt-2 text-sm font-bold text-blue-900">
                                {{ $start->translatedFormat('d F Y') }}
                            </p>
                            <p class="mt-1 text-xs text-blue-700">
                                sampai
                                {{ $end ? $end->translatedFormat('d F Y') : 'Belum ditentukan' }}
                            </p>
                        </div>

                        <div class="rounded-lg bg-gray-50 p-3">
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Periode Proyek
                            </p>
                            <p class="mt-2 text-sm font-bold text-gray-900">
                                {{ $assignment->project->start_date
                                    ? $assignment->project->start_date->translatedFormat('d F Y')
                                    : 'Belum ditentukan' }}
                            </p>
                            <p class="mt-1 text-xs text-gray-500">
                                sampai
                                {{ $assignment->project->end_date
                                    ? $assignment->project->end_date->translatedFormat('d F Y')
                                    : 'Belum ditentukan' }}
                            </p>
                        </div>
                    </div>
                    <div class="mt-5 flex justify-end border-t border-gray-100 pt-4">
    <a
        href="{{ route('pekerja.schedule.show', $assignment->id) }}"
        class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700"
    >
        Lihat Detail

        <svg class="h-4 w-4" viewBox="0 0 24 24"
            fill="none" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M9 18l6-6-6-6"/>
        </svg>
    </a>
</div>
                </article>
            @empty
                <div class="py-10 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-100">
                        <svg class="h-7 w-7 text-gray-400" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.7">
                            <rect x="3" y="4" width="18" height="17" rx="2"/>
                            <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                        </svg>
                    </div>
                    <h3 class="mt-4 font-semibold text-gray-900">
                        Belum Ada Jadwal Pekerjaan
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Jadwal penempatan pekerjaan Anda akan muncul di sini.
                    </p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- Kalender --}}
    <section class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-gray-900">
                    Kalender Penempatan
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Lihat periode pekerjaan berdasarkan tanggal.
                </p>
            </div>

            <button
                type="button"
                wire:click="goToToday"
                class="rounded-lg border border-gray-200 px-3 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-50"
            >
                Hari Ini
            </button>
        </div>



<div class="mt-5 grid grid-cols-[40px_minmax(0,1fr)_40px] items-center gap-2 sm:gap-3">

    {{-- Previous Month --}}
    <button
        type="button"
        wire:click="previousMonth"
        class="flex h-11 w-10 items-center justify-center rounded-xl border border-gray-300 bg-white text-gray-600 shadow-sm transition hover:border-blue-400 hover:text-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-100"
        aria-label="Bulan sebelumnya"
    >
        <svg class="h-5 w-5" viewBox="0 0 24 24"
            fill="none" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="m15 18-6-6 6-6"/>
        </svg>
    </button>

    {{-- Month and Year Dropdown --}}
    <div class="flex min-w-0 w-full gap-2">

        {{-- Month --}}
        <div
            x-data="{ open: false }"
            class="relative min-w-0 flex-1"
        >
            <button
                type="button"
                x-on:click="open = !open"
                class="flex min-h-11 w-full items-center justify-between rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition hover:border-blue-400 focus:outline-none focus:ring-4 focus:ring-blue-100"
            >
                <span class="truncate">
                    {{ \Carbon\Carbon::create()->month($selectedMonth)->translatedFormat('F') }}
                </span>

                <svg
                    class="h-4 w-4 shrink-0 text-gray-500 transition"
                    x-bind:class="{ 'rotate-180': open }"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                </svg>
            </button>

            <div
                x-cloak
                x-show="open"
                x-transition.origin.top
                x-on:click.outside="open = false"
                class="absolute left-0 z-50 mt-2 max-h-64 w-full overflow-y-auto rounded-xl border border-gray-200 bg-white py-1 shadow-xl"
            >
                @foreach (range(1, 12) as $month)
                    <button
                        type="button"
                        wire:click="$set('selectedMonth', {{ $month }})"
                        x-on:click="open = false"
                        @class([
                            'flex w-full items-center justify-between px-4 py-2.5 text-left text-sm transition hover:bg-gray-100',
                            'bg-blue-50 font-semibold text-blue-700' => $selectedMonth === $month,
                            'text-gray-700' => $selectedMonth !== $month,
                        ])
                    >
                        {{ \Carbon\Carbon::create()->month($month)->translatedFormat('F') }}

                        @if ($selectedMonth === $month)
                            <span class="text-blue-600">✓</span>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Year --}}
        <div
            x-data="{ open: false }"
            class="relative w-[110px] shrink-0 sm:w-[125px]"
        >
            <button
                type="button"
                x-on:click="open = !open"
                class="flex min-h-11 w-full items-center justify-between rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition hover:border-blue-400 focus:outline-none focus:ring-4 focus:ring-blue-100"
            >
                <span>{{ $selectedYear }}</span>

                <svg
                    class="h-4 w-4 shrink-0 text-gray-500 transition"
                    x-bind:class="{ 'rotate-180': open }"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="m19.5 8.25-7.5 7.5-7.5-7.5"/>
                </svg>
            </button>

            <div
                x-cloak
                x-show="open"
                x-transition.origin.top
                x-on:click.outside="open = false"
                class="absolute right-0 z-50 mt-2 max-h-64 w-full overflow-y-auto rounded-xl border border-gray-200 bg-white py-1 shadow-xl"
            >
                @foreach ($yearOptions as $year)
                    <button
                        type="button"
                        wire:click="$set('selectedYear', {{ $year }})"
                        x-on:click="open = false"
                        @class([
                            'flex w-full items-center justify-between px-4 py-2.5 text-left text-sm transition hover:bg-gray-100',
                            'bg-blue-50 font-semibold text-blue-700' => $selectedYear === $year,
                            'text-gray-700' => $selectedYear !== $year,
                        ])
                    >
                        {{ $year }}

                        @if ($selectedYear === $year)
                            <span class="text-blue-600">✓</span>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>

    </div>

    {{-- Next Month --}}
    <button
        type="button"
        wire:click="nextMonth"
        class="flex h-11 w-10 items-center justify-center rounded-xl border border-gray-300 bg-white text-gray-600 shadow-sm transition hover:border-blue-400 hover:text-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-100"
        aria-label="Bulan berikutnya"
    >
        <svg class="h-5 w-5" viewBox="0 0 24 24"
            fill="none" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="m9 18 6-6-6-6"/>
        </svg>
    </button>

</div>



        <div class="mt-5 grid grid-cols-7 gap-1.5 sm:gap-2">
            @foreach (['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $day)
                <div class="py-2 text-center text-xs font-semibold text-gray-500">
                    {{ $day }}
                </div>
            @endforeach

            @foreach ($calendarDays as $day)
                @php
                $dayJobs = collect($day['jobs'])
                    ->map(fn ($id) => $assignments->firstWhere('id', $id))
                    ->filter();

                $hasActiveJobs = $dayJobs->contains(
                    fn ($assignment) => in_array(
                        $assignment->project?->status,
                        ['planning', 'on_progress'],
                        true
                    )
                );

                $hasCompletedJobs = $dayJobs->contains(
                    fn ($assignment) =>
                        $assignment->project?->status === 'completed'
                );
            @endphp

                <div
                    title="{{ $dayJobs->pluck('project.project_name')->implode(', ') }}"
                    @class([
                        'flex min-h-12 flex-col items-center justify-center rounded-lg border p-1 transition sm:min-h-16',

                        'border-transparent text-gray-300' => !$day['in_month'],

                        'border-blue-200 bg-blue-100 text-blue-800' =>
                            $day['in_month'] && $hasActiveJobs,

                        'border-emerald-200 bg-emerald-100 text-emerald-800' =>
                            $day['in_month'] && !$hasActiveJobs && $hasCompletedJobs,

                        'border-transparent text-gray-700 hover:bg-gray-50' =>
                            $day['in_month'] && !$hasActiveJobs && !$hasCompletedJobs,

                        'ring-2 ring-blue-500 ring-offset-1' => $day['is_today'],
                    ])
                        {{ !$day['in_month'] ? 'border-transparent text-gray-300' : '' }}
                        {{ $day['in_month'] && $day['has_jobs'] ? 'border-blue-200 bg-blue-100 text-blue-800' : '' }}
                        {{ $day['in_month'] && !$day['has_jobs'] ? 'border-transparent text-gray-700 hover:bg-gray-50' : '' }}
                        {{ $day['is_today'] ? 'ring-2 ring-blue-500 ring-offset-1' : '' }}"
                >
                    <span class="text-sm font-semibold">
                        {{ $day['number'] }}
                    </span>

                    @if ($day['in_month'] && $dayJobs->count() > 0)
                        <span class="mt-0.5 text-[9px] font-semibold leading-tight sm:text-[10px]">
                            {{ $dayJobs->count() }} jadwal
                        </span>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="mt-5 flex flex-wrap items-center gap-4 border-t border-gray-100 pt-4">

            <div class="flex items-center gap-2">
                <span class="h-3 w-3 rounded-sm bg-blue-100 ring-1 ring-blue-200"></span>
                <span class="text-xs text-gray-500">
                    Proyek berlangsung
                </span>
            </div>

            <div class="flex items-center gap-2">
                <span class="h-3 w-3 rounded-sm bg-emerald-100 ring-1 ring-emerald-200"></span>
                <span class="text-xs text-gray-500">
                    Proyek selesai
                </span>
            </div>

            <div class="flex items-center gap-2">
                <span class="h-3 w-3 rounded-sm border border-blue-500 bg-white"></span>
                <span class="text-xs text-gray-500">
                    Hari ini
                </span>
            </div>

        </div>
    </section>
</div>
