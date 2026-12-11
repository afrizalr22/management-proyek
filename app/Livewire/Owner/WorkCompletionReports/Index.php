<?php

namespace App\Livewire\Owner\WorkCompletionReports;

use App\Actions\Projects\CreateWorkCompletionReport;
use App\Models\Project;
use App\Models\User;
use App\Models\WorkCompletionReport;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    use WithFileUploads;

    public string $search = '';

    public string $statusFilter = '';

    /** @var array<int, TemporaryUploadedFile> */
    public array $signedFiles = [];

    public function mount(): void
    {
        $this->authorizeOwner();
    }

    private function authorizeOwner(): void
    {
        $actor = Auth::user();

        abort_unless(
            $actor instanceof User
            && $actor->hasRole('owner'),
            403
        );
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->authorizeOwner();

        $this->reset([
            'search',
            'statusFilter',
        ]);

        $this->resetPage();
    }

    public function createReport(
        int $projectId,
        CreateWorkCompletionReport $create
    ): void {
        $this->authorizeOwner();

        $this->resetValidation('project');

        $report = $create(
            Project::query()->findOrFail($projectId)
        );

        session()->flash(
            'bappSuccess',
            "BAPP {$report->report_number} berhasil dibuat."
        );
    }

    public function uploadSignedReport(int $reportId): void
    {
        $this->authorizeOwner();

        $field = "signedFiles.{$reportId}";

        $this->validate(
            [
                $field => [
                    'required',
                    'file',
                    'mimes:pdf',
                    'max:5120',
                ],
            ],
            [
                "{$field}.required" =>
                    'Pilih PDF BAPP bertanda tangan.',

                "{$field}.file" =>
                    'Unggahan harus berupa file.',

                "{$field}.mimes" =>
                    'BAPP bertanda tangan harus berupa PDF.',

                "{$field}.max" =>
                    'Ukuran PDF maksimal 5 MB.',
            ]
        );

        $path = null;

        try {
            DB::transaction(function () use (
                $reportId,
                $field,
                &$path
            ): void {
                $report = WorkCompletionReport::query()
                    ->lockForUpdate()
                    ->findOrFail($reportId);

                if ($report->signed_pdf_path) {
                    throw ValidationException::withMessages([
                        $field =>
                            'PDF bertanda tangan sudah tersimpan untuk BAPP ini.',
                    ]);
                }

                $path = $this->signedFiles[$reportId]
                    ->store('signed-bapp', 'local');

                if ($path === false) {
                    throw ValidationException::withMessages([
                        $field =>
                            'PDF gagal disimpan. Silakan coba lagi.',
                    ]);
                }

                $report->signed_pdf_path = $path;

                $report->signed_pdf_uploaded_at = now();

                $report->saveOrFail();
            });
        } catch (\Throwable $exception) {
            if (is_string($path)) {
                Storage::disk('local')->delete($path);
            }

            throw $exception;
        }

        unset($this->signedFiles[$reportId]);

        session()->flash(
            'bappSuccess',
            'BAPP bertanda tangan berhasil disimpan.'
        );
    }

    private function completedProjectsQuery(): Builder
    {
        return Project::query()
            ->where('status', 'completed');
    }

    private function applyStatusFilter(
        Builder $query,
        string $status
    ): Builder {
        return match ($status) {
            'not_created' =>
                $query->whereDoesntHave(
                    'workCompletionReport'
                ),

            'waiting_signature' =>
                $query->whereHas(
                    'workCompletionReport',
                    fn (Builder $report): Builder =>
                        $report->where(
                            fn (Builder $condition): Builder =>
                                $condition
                                    ->whereNull('signed_pdf_path')
                                    ->orWhere('signed_pdf_path', '')
                                    ->orWhereNull('signed_pdf_uploaded_at')
                        )
                ),

            'signed' =>
                $query->whereHas(
                    'workCompletionReport',
                    fn (Builder $report): Builder =>
                        $report
                            ->whereNotNull('signed_pdf_path')
                            ->where('signed_pdf_path', '!=', '')
                            ->whereNotNull('signed_pdf_uploaded_at')
                ),

            default => $query,
        };
    }

    public function render()
    {
        $this->authorizeOwner();

        /*
         * Statistik seluruh Project selesai.
         * Tidak terpengaruh pencarian dan filter.
         */
        $baseQuery = $this->completedProjectsQuery();

        $statistics = [
            'total' => (clone $baseQuery)->count(),

            'not_created' => $this->applyStatusFilter(
                clone $baseQuery,
                'not_created'
            )->count(),

            'waiting_signature' => $this->applyStatusFilter(
                clone $baseQuery,
                'waiting_signature'
            )->count(),

            'signed' => $this->applyStatusFilter(
                clone $baseQuery,
                'signed'
            )->count(),
        ];

        /*
         * Daftar Project dan dokumen BAPP.
         */
        $query = $this->completedProjectsQuery()
            ->with([
                'client',
                'workCompletionReport',
            ]);

        $search = trim($this->search);

        if ($search !== '') {
            $query->where(
                function (Builder $query) use ($search): void {
                    $query
                        ->where(
                            'project_name',
                            'like',
                            "%{$search}%"
                        )
                        ->orWhere(
                            'project_code',
                            'like',
                            "%{$search}%"
                        )
                        ->orWhereHas(
                            'client',
                            fn (Builder $client): Builder =>
                                $client->where(
                                    'company_name',
                                    'like',
                                    "%{$search}%"
                                )
                        )
                        ->orWhereHas(
                            'workCompletionReport',
                            fn (Builder $report): Builder =>
                                $report->where(
                                    'report_number',
                                    'like',
                                    "%{$search}%"
                                )
                        );
                }
            );
        }

        $this->applyStatusFilter(
            $query,
            $this->statusFilter
        );

        $projects = $query
            ->orderBy('project_name')
            ->orderBy('id')
            ->paginate(10);

        return view(
            'livewire.owner.work-completion-reports.index',
            [
                'projects' => $projects,
                'statistics' => $statistics,
            ]
        );
    }
}