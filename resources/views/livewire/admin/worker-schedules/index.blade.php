<div class="space-y-6">
    <x-ui.page-header
        title="Rekap Jadwal Pekerja"
        description="Lihat penempatan Pekerja, Mandor, dan lokasi kerja lintas Project."
    />

    <x-ui.info-card>
        <div class="space-y-4 p-5">
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
                <div>
                <label for="schedule-worker" class="mb-1 block text-sm font-medium text-gray-700">
                    Pekerja
                </label>

                <x-owner.project.project-person-picker
                    id="schedule-worker"
                    field="workerId"
                    :people="$workers"
                    placeholder="Semua Pekerja"
                    all-label="Semua Pekerja"
                    :live="true"
                />
            </div>

            <div>
                <label for="schedule-project" class="mb-1 block text-sm font-medium text-gray-700">
                    Project
                </label>

                <x-owner.project.project-person-picker
                    id="schedule-project"
                    field="projectId"
                    :people="$projects"
                    display-field="project_name"
                    placeholder="Semua Project"
                    all-label="Semua Project"
                    :live="true"
                />
            </div>

            <div>
                <label for="schedule-mandor" class="mb-1 block text-sm font-medium text-gray-700">
                    Mandor
                </label>

                <x-owner.project.project-person-picker
                    id="schedule-mandor"
                    field="mandorId"
                    :people="$mandors"
                    placeholder="Semua Mandor"
                    all-label="Semua Mandor"
                    :live="true"
                />
            </div>

                <label class="block text-sm font-medium text-gray-700">
                    Dari tanggal
                    <input type="date" wire:model.live="fromDate"
                        class="mt-1 block w-full rounded-xl border-gray-300 text-sm">
                </label>

                <label class="block text-sm font-medium text-gray-700">
                    Sampai tanggal
                    <input type="date" wire:model.live="toDate"
                        class="mt-1 block w-full rounded-xl border-gray-300 text-sm">
                </label>
            </div>

            @if ($invalidPeriod)
                <p class="text-sm text-red-600" role="alert">
                    Sampai tanggal tidak boleh sebelum Dari tanggal.
                </p>
            @endif

            <button type="button" wire:click="resetFilters"
                class="rounded-xl border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                Reset Filter
            </button>
        </div>
    </x-ui.info-card>

    <x-ui.info-card class="overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px] text-left text-sm">
                <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-500">
                    <tr>
                        <th scope="col" class="px-5 py-4">Pekerja</th>
                        <th scope="col" class="px-5 py-4">Project</th>
                        <th scope="col" class="px-5 py-4">Mandor</th>
                        <th scope="col" class="px-5 py-4">Lokasi</th>
                        <th scope="col" class="px-5 py-4">Jadwal Penempatan</th>
                        <th scope="col" class="px-5 py-4">Status Penempatan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($schedules as $schedule)
                        <tr wire:key="worker-schedule-{{ $schedule->id }}" class="hover:bg-gray-50">
                            <td class="px-5 py-4 font-semibold text-gray-900">
                                {{ $schedule->worker?->name ?? '—' }}
                            </td>
                            <td class="px-5 py-4">{{ $schedule->project?->project_name ?? '—' }}</td>
                            <td class="px-5 py-4">{{ $schedule->project?->mandor?->name ?? '—' }}</td>
                            <td class="px-5 py-4">{{ $schedule->project?->location ?? '—' }}</td>
                            <td class="px-5 py-4">
                                {{ $schedule->recap_start ? \Illuminate\Support\Carbon::parse($schedule->recap_start)->format('d/m/Y') : '—' }}
                                sampai
                                {{ $schedule->recap_end ? \Illuminate\Support\Carbon::parse($schedule->recap_end)->format('d/m/Y') : '—' }}

                                @if (!$schedule->scheduled_start_date || !$schedule->scheduled_end_date)
                                    <p class="mt-1 text-xs text-gray-500">Tanggal kosong mengacu ke jadwal Project.</p>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                @if ($schedule->status === 'active')
                                    <x-ui.badge color="green">Aktif</x-ui.badge>
                                @else
                                    <x-ui.badge color="gray">Nonaktif</x-ui.badge>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-gray-500">
                                Tidak ada jadwal yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-ui.info-card>

    @if ($schedules->hasPages())
        <div class="rounded-xl border border-gray-200 bg-white p-4">
            {{ $schedules->links() }}
        </div>
    @endif
</div>