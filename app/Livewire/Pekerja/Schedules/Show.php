<?php

namespace App\Livewire\Pekerja\Schedules;

use App\Models\ProjectWorker;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Show extends Component
{
    public ProjectWorker $assignment;

    public function mount(ProjectWorker $assignment): void
{
    abort_unless(
        (int) $assignment->worker_id === (int) Auth::id(),
        404
    );

    $assignment->load('project');

    $project = $assignment->project;

    abort_unless($project, 404);

    $isActiveAssignment =
        $assignment->status === 'active'
        && in_array(
            $project->status,
            ['planning', 'on_progress'],
            true
        );

    $isCompletedAssignment =
        $assignment->status === 'inactive'
        && $project->status === 'completed';

    abort_unless(
        $isActiveAssignment || $isCompletedAssignment,
        404
    );

    $this->assignment = $assignment->load([
        'project.client',
        'project.mandor',
        'worker',
    ]);
}

    public function render()
    {
        $project = $this->assignment->project;
        $workerId = Auth::id();

        $tasks = Task::query()
            ->with('mandor')
            ->where('project_id', $project->id)
            ->where(function ($query) use ($workerId) {
                $query->where('worker_id', $workerId)
                    ->orWhereHas('workers', function ($workerQuery) use ($workerId) {
                        $workerQuery->where(
                            'users.id',
                            $workerId
                        );
                    });
            })
            ->orderBy('start_at')
            ->get();

        return view(
            'livewire.pekerja.schedules.show',
            [
                'assignment' => $this->assignment,
                'project' => $project,
                'tasks' => $tasks,
            ]
        );
    }
}
