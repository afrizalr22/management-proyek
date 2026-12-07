@props([
    'workerSchedules',
    'workers',
])

@php
    $workersById = $workers->keyBy('id');

    $selectedSchedules = collect($workerSchedules)->filter(
        fn ($schedule) => $workersById->has($schedule['worker_id'] ?? '')
    );
@endphp

<x-ui.info-card>
    <div class="p-5">
        <h2 class="text-lg font-bold text-gray-900">Ringkasan Pekerja</h2>

        <ul class="mt-3 divide-y divide-gray-100">
            @forelse ($selectedSchedules as $index => $schedule)
                <li wire:key="worker-summary-{{ $index }}" class="py-3">
                    <p class="text-sm font-semibold text-gray-900">
                        {{ $workersById->get($schedule['worker_id'])->name }}
                    </p>

                    <p class="mt-1 text-xs text-gray-500">
                        @if (!empty($schedule['start_date']) && !empty($schedule['end_date']))
                            {{ $schedule['start_date'] }} sampai {{ $schedule['end_date'] }}
                        @else
                            Tanggal penempatan belum lengkap
                        @endif
                    </p>
                </li>
            @empty
                <li class="text-sm text-gray-500">Belum ada Pekerja yang dipilih.</li>
            @endforelse
        </ul>
    </div>
</x-ui.info-card>