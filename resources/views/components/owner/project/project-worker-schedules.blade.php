@props([
    'workerSchedules',
    'workers',
])

<x-ui.info-card>
            <div class="space-y-4 p-5">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Jadwal Pekerja</h2>
                        <p class="mt-1 text-sm text-gray-500">
                            Lokasi penempatan mengikuti lokasi Project.
                        </p>
                    </div>

                    <button
                        type="button"
                        wire:click="addWorkerSchedule"
                        class="rounded-xl border border-blue-200 bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700"
                    >
                        Tambah Pekerja
                    </button>
                </div>

                @error('workerSchedules')
                    <p class="rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                        {{ $message }}
                    </p>
                @enderror

                @forelse ($workerSchedules as $index => $schedule)
                    <div
                        wire:key="project-worker-schedule-{{ $index }}"
                        class="grid grid-cols-1 gap-3 rounded-xl border border-gray-200 p-4"
                    >
                        <div class="space-y-1 text-sm font-medium text-gray-700">
                        <label for="project-worker-{{ $index }}">Pekerja</label>

                        <x-owner.project.project-person-picker
                            id="project-worker-{{ $index }}"
                            field="workerSchedules.{{ $index }}.worker_id"
                            :people="$workers"
                            placeholder="Pilih Pekerja"
                        />

                        @error("workerSchedules.$index.worker_id")
                            <span class="block text-sm text-red-600">{{ $message }}</span>
                        @enderror
                    </div>

                        <div class="space-y-1 text-sm font-medium text-gray-700">
                            <span>Tanggal mulai</span>
                            <input
                                type="date"
                                wire:model="workerSchedules.{{ $index }}.start_date"
                                class="block w-full rounded-lg border-gray-300 text-sm"
                            >
                            @error("workerSchedules.$index.start_date")
                                <span class="block text-sm text-red-600">{{ $message }}</span>
                            @enderror
                        </div>

                        <label class="space-y-1 text-sm font-medium text-gray-700">
                            <span>Tanggal selesai</span>
                            <input
                                type="date"
                                wire:model="workerSchedules.{{ $index }}.end_date"
                                class="block w-full rounded-lg border-gray-300 text-sm"
                            >
                            @error("workerSchedules.$index.end_date")
                                <span class="block text-sm text-red-600">{{ $message }}</span>
                            @enderror
                        </label>

                        <div class="pt-6">
                            <button
                                type="button"
                                wire:click="removeWorkerSchedule({{ $index }})"
                                class="rounded-lg border border-red-200 px-3 py-2 text-sm font-semibold text-red-600"
                            >
                                Hapus
                            </button>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-gray-500">Belum ada Pekerja yang dijadwalkan.</p>
                @endforelse
            </div>
        </x-ui.info-card>