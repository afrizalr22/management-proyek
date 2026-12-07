<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectWorker extends Model
{
    protected $fillable = [
        'project_id',
        'worker_id',
        'assigned_by',
        'status',
        'joined_at',
        'ended_at',
        'scheduled_start_date',
        'scheduled_end_date',
    ];

    protected function casts(): array
    {
        return [
            'joined_at' => 'datetime',
            'ended_at' => 'datetime',
            'scheduled_start_date' => 'date',
            'scheduled_end_date' => 'date',
        ];
    }

    public function workScheduleBlocker(): ?string
    {
        $startDate = $this->scheduled_start_date;

        if ($startDate === null) {
            return null;
        }

        if (today()->lt($startDate)) {
            return 'Jadwal penempatan Anda dimulai pada '
                . $startDate->format('d/m/Y') . '.';
        }

        $previousProject = DB::table('project_workers as assignments')
            ->join('projects', 'projects.id', '=', 'assignments.project_id')
            ->join('tasks', 'tasks.project_id', '=', 'projects.id')
            ->join('task_workers', 'task_workers.task_id', '=', 'tasks.id')
            ->where('assignments.worker_id', $this->worker_id)
            ->where('task_workers.worker_id', $this->worker_id)
            ->where('assignments.project_id', '!=', $this->project_id)
            ->where('assignments.status', 'active')
            ->whereIn('projects.status', ['planning', 'on_progress'])
            ->whereNotIn('tasks.status', ['completed', 'cancelled'])
            ->whereRaw(
                'COALESCE(assignments.scheduled_start_date, projects.start_date) < ?',
                [$startDate->toDateString()]
            )
            ->orderBy('projects.id')
            ->value('projects.project_name');

        if ($previousProject !== null) {
            return "Anda masih memiliki Task yang belum tuntas di {$previousProject}.";
        }

        return null;
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function worker(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'worker_id'
        );
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'assigned_by'
        );
    }
}