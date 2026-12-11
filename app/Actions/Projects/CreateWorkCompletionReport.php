<?php

namespace App\Actions\Projects;

use App\Models\Project;
use App\Models\WorkCompletionReport;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateWorkCompletionReport
{
    public function __invoke(Project $project): WorkCompletionReport
    {
        return DB::transaction(function () use ($project): WorkCompletionReport {
            $project = Project::query()
                ->whereKey($project->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($project->status !== 'completed') {
                throw ValidationException::withMessages([
                    'project' => 'BAPP hanya dapat dibuat untuk proyek yang sudah selesai.',
                ]);
            }

            $existingReport = $project->workCompletionReport()->first();

            if ($existingReport) {
                return $existingReport;
            }

            $quotation = $project->quotation()
                ->where('status', 'approved')
                ->first();

            if (! $quotation) {
                throw ValidationException::withMessages([
                    'project' => 'Proyek ini belum memiliki quotation yang disetujui.',
                ]);
            }

            $completedTasks = $project->tasks()
                ->where('status', 'completed')
                ->orderBy('id')
                ->pluck('title')
                ->all();

            if ($completedTasks === []) {
                throw ValidationException::withMessages([
                    'project' => 'Proyek ini belum memiliki pekerjaan yang tercatat selesai.',
                ]);
            }

            $reportDate = today();

            return $project->workCompletionReport()->create([
                'report_number' => sprintf(
                    'BAPP/%s/%05d',
                    $reportDate->format('Y'),
                    $project->id,
                ),
                'report_date' => $reportDate,
                'document_data' => [
                    'project_code' => $project->project_code,
                    'project_name' => $project->project_name,
                    'project_location' => $project->location,
                    'client_name' => $quotation->client_name,
                    'quotation_number' => $quotation->quotation_number,
                    'contract_value' => (string) $quotation->grand_total,
                    'completed_tasks' => $completedTasks,
                ],
            ]);
        });
    }
}
