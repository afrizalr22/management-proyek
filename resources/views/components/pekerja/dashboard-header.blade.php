@props([
    'worker',
    'activeProjects',
    'statistics' => [],
])

@php
    $primaryProject = $activeProjects->first();

    $activeTasks = (int) (
        $statistics['active_tasks'] ?? 0
    );
@endphp

<header class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
    <div class="min-w-0">
        <p class="text-sm font-semibold text-blue-600">
            Dashboard Pekerja
        </p>

        <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
            Selamat datang, {{ $worker->name }}
        </h1>

        @if ($primaryProject)
            <p class="mt-2 text-sm leading-6 text-slate-500 sm:text-base">
                Anda sedang bertugas pada

                <span class="font-semibold text-slate-700">
                    {{ $primaryProject->project_name }}
                </span>

                @if ($activeProjects->count() > 1)
                    dan {{ $activeProjects->count() - 1 }} proyek lainnya.
                @else
                    .
                @endif
            </p>
        @else
            <p class="mt-2 text-sm leading-6 text-slate-500 sm:text-base">
                Saat ini belum ada proyek aktif yang ditugaskan kepada Anda.
            </p>
        @endif
    </div>


<div class="flex flex-col gap-3 sm:flex-row sm:items-stretch">
    {{-- Kartu Pekerjaan Saya --}}
    <a
        href="{{ route('pekerja.task.index') }}"
        wire:navigate
        @class([
            'flex w-fit min-w-56 shrink-0 items-center gap-3 rounded-xl border px-4 py-3 shadow-sm transition',
            'border-amber-200 bg-amber-50 hover:bg-amber-100' =>
                $activeTasks > 0,
            'border-green-200 bg-green-50 hover:bg-green-100' =>
                $activeTasks === 0,
        ])
    >
        <div
            @class([
                'flex h-10 w-10 shrink-0 items-center justify-center rounded-lg',
                'bg-amber-100 text-amber-600' =>
                    $activeTasks > 0,
                'bg-green-100 text-green-600' =>
                    $activeTasks === 0,
            ])
        >
            <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.8"
                stroke="currentColor"
                class="h-5 w-5"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M3.75 6.75A2.25 2.25 0 0 1 6 4.5h4.5l2.25 2.25H18a2.25 2.25 0 0 1 2.25 2.25v8.25A2.25 2.25 0 0 1 18 19.5H6a2.25 2.25 0 0 1-2.25-2.25V6.75Z"
                />
            </svg>
        </div>

        <div class="min-w-0">
            <p
                @class([
                    'text-xs font-medium',
                    'text-amber-600' => $activeTasks > 0,
                    'text-green-600' => $activeTasks === 0,
                ])
            >
                Pekerjaan Saya
            </p>

            <p
                @class([
                    'mt-0.5 text-sm font-semibold',
                    'text-amber-800' => $activeTasks > 0,
                    'text-green-800' => $activeTasks === 0,
                ])
            >
                @if ($activeTasks > 0)
                    {{ $activeTasks }} pekerjaan aktif
                @else
                    Tidak ada pekerjaan aktif
                @endif
            </p>
        </div>
    </a>

    {{-- Kartu Tanggal --}}
    <div class="inline-flex w-fit shrink-0 items-center gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-sm">
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
            <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.8"
                stroke="currentColor"
                class="h-5 w-5"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M6.75 3v2.25M17.25 3v2.25M3.75 9.75h16.5M5.25 5.25h13.5A1.5 1.5 0 0 1 20.25 6.75v12a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-12a1.5 1.5 0 0 1 1.5-1.5Z"
                />
            </svg>
        </div>

        <div>
            <p class="text-xs text-slate-400">
                Hari ini
            </p>

            <p class="text-sm font-semibold text-slate-700">
                {{ now()->locale('id')->translatedFormat('l, d F Y') }}
            </p>
        </div>
    </div>
</div>

</header>