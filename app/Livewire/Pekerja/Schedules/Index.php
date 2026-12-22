<?php

namespace App\Livewire\Pekerja\Schedules;

use App\Models\ProjectWorker;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Illuminate\Support\Collection;

class Index extends Component
{
    public string $currentMonth;

    public int $selectedMonth;

    public int $selectedYear;

    public function mount(): void
    {
        $this->selectedMonth = (int) now()->format('m');
        $this->selectedYear = (int) now()->format('Y');

        $this->syncCurrentMonth();
    }

    public function updatedSelectedMonth(): void
    {
        $this->syncCurrentMonth();
    }

    public function updatedSelectedYear(): void
    {
        $this->syncCurrentMonth();
    }

    private function syncCurrentMonth(): void
    {
        $month = max(1, min(12, $this->selectedMonth));

        $year = max(2000, min(2100, $this->selectedYear));

        $this->selectedMonth = $month;
        $this->selectedYear = $year;

        $this->currentMonth = CarbonImmutable::create(
            $year,
            $month,
            1
        )->format('Y-m');
    }

    public function previousMonth(): void
    {
        $month = CarbonImmutable::createFromFormat(
            '!Y-m',
            $this->currentMonth
        )->subMonth();

        $this->selectedMonth = (int) $month->format('m');
        $this->selectedYear = (int) $month->format('Y');

        $this->syncCurrentMonth();
    }

    public function nextMonth(): void
    {
        $month = CarbonImmutable::createFromFormat(
            '!Y-m',
            $this->currentMonth
        )->addMonth();

        $this->selectedMonth = (int) $month->format('m');
        $this->selectedYear = (int) $month->format('Y');

        $this->syncCurrentMonth();
    }

    public function goToToday(): void
    {
        $this->selectedMonth = (int) now()->format('m');
        $this->selectedYear = (int) now()->format('Y');

        $this->syncCurrentMonth();
    }

    private function assignments(): Collection
    {
        return ProjectWorker::query()
            ->with('project')
            ->where('worker_id', Auth::id())
            ->where(function ($query) {
                $query->where('status', 'active')
                    ->orWhere(function ($query) {
                        $query->where('status', 'inactive')
                            ->whereHas('project', function ($projectQuery) {
                                $projectQuery->where(
                                    'status',
                                    'completed'
                                );
                            });
                    });
            })
            ->whereHas('project', function ($query) {
                $query->whereIn('status', [
                    'planning',
                    'on_progress',
                    'completed',
                ]);
            })
            ->get()
            ->filter(function ($assignment) {
                return $assignment->project !== null
                    && (
                        $assignment->scheduled_start_date
                        ?? $assignment->project->start_date
                    ) !== null;
            })
            ->map(function ($assignment) {
                $project = $assignment->project;

                $assignment->schedule_start =
                    $assignment->scheduled_start_date
                    ?? $project->start_date;

                $assignment->schedule_end =
                    $assignment->scheduled_end_date
                    ?? $project->end_date;

                return $assignment;
            })
            ->sortBy('schedule_start')
            ->values();
    }


    private function calendar(
        CarbonImmutable $month,
        Collection $assignments
    ): array {
        $firstDay = $month->startOfMonth();

        $calendarStart = $firstDay->startOfWeek(
            CarbonImmutable::SUNDAY
        );

        $days = [];

        for ($i = 0; $i < 42; $i++) {
            $date = $calendarStart->addDays($i);

            $jobs = $assignments->filter(function ($assignment) use ($date) {
                $start = CarbonImmutable::parse(
                    $assignment->schedule_start
                )->startOfDay();

                $end = $assignment->schedule_end
                    ? CarbonImmutable::parse(
                        $assignment->schedule_end
                    )->startOfDay()
                    : null;

                return $date->greaterThanOrEqualTo($start)
                    && ($end === null || $date->lessThanOrEqualTo($end));
            });

            $days[] = [
                'date' => $date->toDateString(),
                'number' => $date->day,
                'in_month' => $date->month === $month->month
                    && $date->year === $month->year,
                'is_today' => $date->isToday(),
                'has_jobs' => $jobs->isNotEmpty(),
                'jobs' => $jobs->pluck('id')->values()->all(),
            ];
        }

        return $days;
    }

    public function render()
    {
        $assignments = $this->assignments();

        // Hanya proyek aktif yang dihitung dalam statistik.
        $activeAssignments = $assignments
            ->filter(function ($assignment) {
                return $assignment->status === 'active'
                    && in_array(
                        $assignment->project?->status,
                        ['planning', 'on_progress'],
                        true
                    );
            })
            ->values();

        $today = CarbonImmutable::today();

        $month = CarbonImmutable::createFromFormat(
            '!Y-m',
            $this->currentMonth
        );

        $ongoing = $activeAssignments->filter(
            function ($assignment) use ($today) {
                $start = CarbonImmutable::parse(
                    $assignment->schedule_start
                )->startOfDay();

                $end = $assignment->schedule_end
                    ? CarbonImmutable::parse(
                        $assignment->schedule_end
                    )->startOfDay()
                    : null;

                return $start->lessThanOrEqualTo($today)
                    && (
                        $end === null
                        || $end->greaterThanOrEqualTo($today)
                    );
            }
        )->count();

        $upcoming = $activeAssignments->filter(
            function ($assignment) use ($today) {
                return CarbonImmutable::parse(
                    $assignment->schedule_start
                )->startOfDay()->greaterThan($today);
            }
        )->count();

        $currentYear = (int) now()->format('Y');

        $yearOptions = collect(
            range($currentYear - 5, $currentYear + 10)
        )
            ->push($this->selectedYear)
            ->unique()
            ->sort()
            ->values()
            ->all();

        return view(
            'livewire.pekerja.schedules.index',
            [
                'assignments' => $assignments,

                'calendarDays' => $this->calendar(
                    $month,
                    $assignments
                ),

                'monthLabel' => $month
                    ->locale('id')
                    ->translatedFormat('F Y'),

                'yearOptions' => $yearOptions,

                'ongoingCount' => $ongoing,

                'upcomingCount' => $upcoming,

                'totalCount' => $activeAssignments->count(),
            ]
        );
    }
}
