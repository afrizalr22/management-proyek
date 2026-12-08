<?php

namespace App\Livewire\Admin\WorkerSchedules;

use App\Models\Project;
use App\Models\ProjectWorker;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $workerId = '';
    public string $projectId = '';
    public string $mandorId = '';
    public string $fromDate = '';
    public string $toDate = '';

    public function updated(string $property): void
    {
        if (in_array($property, [
            'workerId', 'projectId', 'mandorId', 'fromDate', 'toDate',
        ], true)) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->reset(['workerId', 'projectId', 'mandorId', 'fromDate', 'toDate']);
        $this->resetPage();
    }

    public function clearScheduleFilter(string $field): void
    {
        abort_unless(in_array($field, ['workerId', 'projectId', 'mandorId'], true), 400);

        $this->reset($field);
        $this->resetPage();
    }

    public function selectScheduleFilter(string $field, int $id): void
    {
        abort_unless(in_array($field, ['workerId', 'projectId', 'mandorId'], true), 400);

        $this->{$field} = (string) $id;
        $this->resetPage();
    }

    public function render()
    {
        $actor = Auth::user();

        abort_unless($actor instanceof User && $actor->hasRole('admin'), 403);

        $start = 'COALESCE(project_workers.scheduled_start_date, projects.start_date)';
        $end = 'COALESCE(project_workers.scheduled_end_date, projects.end_date)';

        $invalidPeriod = $this->fromDate !== ''
            && $this->toDate !== ''
            && $this->fromDate > $this->toDate;

        $schedules = ProjectWorker::query()
            ->join('projects', 'projects.id', '=', 'project_workers.project_id')
            ->select('project_workers.*')
            ->selectRaw("$start as recap_start, $end as recap_end")
            ->with([
                'worker:id,name',
                'project:id,project_name,mandor_id,location',
                'project.mandor:id,name',
            ])
            ->when($this->workerId !== '', fn ($query) =>
                $query->where('project_workers.worker_id', $this->workerId)
            )
            ->when($this->projectId !== '', fn ($query) =>
                $query->where('project_workers.project_id', $this->projectId)
            )
            ->when($this->mandorId !== '', fn ($query) =>
                $query->where('projects.mandor_id', $this->mandorId)
            )
            ->when($this->fromDate !== '', fn ($query) =>
                $query->whereRaw("$end >= ?", [$this->fromDate])
            )
            ->when($this->toDate !== '', fn ($query) =>
                $query->whereRaw("$start <= ?", [$this->toDate])
            )
            ->when($invalidPeriod, fn ($query) => $query->whereRaw('1 = 0'))
            ->orderByDesc('recap_start')
            ->orderByDesc('project_workers.id')
            ->paginate(10);

        return view('livewire.admin.worker-schedules.index', [
            'schedules' => $schedules,
            'invalidPeriod' => $invalidPeriod,
            'workers' => User::query()
                ->whereIn('id', ProjectWorker::query()->select('worker_id'))
                ->orderBy('name')
                ->get(['id', 'name']),
            'projects' => Project::query()
                ->whereHas('workerAssignments')
                ->orderBy('project_name')
                ->get(['id', 'project_name']),
            'mandors' => User::query()
                ->whereIn('id', Project::query()->whereHas('workerAssignments')->select('mandor_id'))
                ->orderBy('name')
                ->get(['id', 'name']),
        ]);
    }
}