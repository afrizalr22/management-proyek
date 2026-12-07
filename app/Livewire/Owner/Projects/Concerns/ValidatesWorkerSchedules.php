<?php

namespace App\Livewire\Owner\Projects\Concerns;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

trait ValidatesWorkerSchedules
{
    private function validateWorkerSchedules(
        array $schedules,
        ?int $exceptProjectId = null
    ): void {
        if ($schedules === []) {
            return;
        }

        $workers = User::query()
            ->role('pekerja')
            ->where('status', 'active')
            ->whereIn('id', array_column($schedules, 'worker_id'))
            ->orderBy('id')
            ->lockForUpdate()
            ->get(['id', 'name'])
            ->keyBy('id');

        foreach ($schedules as $index => $schedule) {
            $field = "workerSchedules.$index.worker_id";
            $worker = $workers->get((int) $schedule['worker_id']);

            if (!$worker) {
                throw ValidationException::withMessages([
                    $field => 'Pilih Pekerja yang masih berstatus aktif.',
                ]);
            }

            $conflict = DB::table('project_workers')
                ->join('projects', 'projects.id', '=', 'project_workers.project_id')
                ->where('project_workers.worker_id', $worker->id)
                ->where('project_workers.status', 'active')
                ->whereIn('projects.status', ['planning', 'on_progress'])
                ->when(
                    $exceptProjectId !== null,
                    fn ($query) => $query->where(
                        'project_workers.project_id',
                        '!=',
                        $exceptProjectId
                    )
                )
                ->whereRaw(
                    'COALESCE(project_workers.scheduled_start_date, projects.start_date) <= ?',
                    [$schedule['end_date']]
                )
                ->where(function ($query) use ($schedule): void {
                    $query->whereRaw(
                        'COALESCE(project_workers.scheduled_end_date, projects.end_date) >= ?',
                        [$schedule['start_date']]
                    )->orWhereRaw(
                        'COALESCE(project_workers.scheduled_end_date, projects.end_date) IS NULL'
                    );
                })
                ->lockForUpdate()
                ->first([
                    'projects.project_name',
                    DB::raw(
                        'COALESCE(project_workers.scheduled_start_date, projects.start_date) as schedule_start'
                    ),
                    DB::raw(
                        'COALESCE(project_workers.scheduled_end_date, projects.end_date) as schedule_end'
                    ),
                ]);

            if ($conflict) {
                throw ValidationException::withMessages([
                    $field => sprintf(
                        '%s sudah dijadwalkan di %s pada %s sampai %s.',
                        $worker->name,
                        $conflict->project_name,
                        $conflict->schedule_start,
                        $conflict->schedule_end ?? 'tanggal akhir belum ditentukan'
                    ),
                ]);
            }
        }
    }
}