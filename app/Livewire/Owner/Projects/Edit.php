<?php

namespace App\Livewire\Owner\Projects;

use App\Models\Client;
use App\Models\Project;
use App\Models\Quotation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Livewire\Owner\Projects\Concerns\ValidatesWorkerSchedules;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use RuntimeException;
use Throwable;

class Edit extends Component
{
    use ValidatesWorkerSchedules;
    public Project $project;

    public ?Quotation $sourceQuotation = null;

    public string $pageTitle = 'Edit Project';

    public string $pageDescription =
        'Perbarui informasi Project yang telah dibuat.';

    public ?int $clientId = null;

    public ?int $mandorId = null;

    public string $projectCode = '';

    public string $projectName = '';

    public string $location = '';

    public string $description = '';

    public string $contractNumber = '';

    public string $contractDate = '';

    public $projectBudget = 0;

    public $contractValue = 0;

    public string $startDate = '';

    public string $endDate = '';

    public array $workerSchedules = [];

    public function addWorkerSchedule(): void
        {
            $this->workerSchedules[] = [
                'worker_id' => '',
                'start_date' => $this->startDate,
                'end_date' => $this->endDate,
            ];
        }

        public function removeWorkerSchedule(int $index): void
        {
            unset($this->workerSchedules[$index]);

            $this->resetValidation([
                "workerSchedules.$index.worker_id",
                "workerSchedules.$index.start_date",
                "workerSchedules.$index.end_date",
            ]);
        }

    public function mount(Project $project): void
    {
        $this->authorizeUpdateProject();

        abort_unless(
            in_array(
                $project->status,
                [
                    'planning',
                    'on_progress',
                ],
                true
            ),
            403,
            'Project yang telah selesai atau dibatalkan tidak dapat diubah.'
        );

        $project->load([
            'client',
            'mandor',

            'quotation' => fn ($query) => $query
                ->with([
                    'creator:id,name,email',

                    'items' => fn ($query) => $query
                        ->orderBy('sort_order')
                        ->orderBy('id'),
                ]),
        ]);

        $this->project = $project;

        $this->sourceQuotation =
            $project->quotation;

        $this->clientId =
            $project->client_id;

        $this->mandorId =
            $project->mandor_id;

        $this->projectCode =
            $project->project_code;

        $this->projectName =
            $project->project_name;

        $this->location =
            $project->location ?? '';

        $this->description =
            $project->description ?? '';

        $this->contractNumber =
            $project->contract_number ?? '';

        $this->contractDate =
            $project->contract_date
                ? $project->contract_date->format('Y-m-d')
                : '';

        $this->projectBudget =
            (float) $project->project_budget;

        $this->contractValue =
            (float) $project->contract_value;

        $this->startDate =
            $project->start_date
                ? $project->start_date->format('Y-m-d')
                : '';

        $this->endDate =
            $project->end_date
                ? $project->end_date->format('Y-m-d')
                : '';
        $this->workerSchedules = $project->workerAssignments()
            ->where('status', 'active')
            ->orderBy('id')
            ->get()
            ->map(fn ($assignment) => [
                'worker_id' => (int) $assignment->worker_id,
                'start_date' => $assignment->scheduled_start_date?->format('Y-m-d')
                    ?? $this->startDate,
                'end_date' => $assignment->scheduled_end_date?->format('Y-m-d')
                    ?? $this->endDate,
            ])
            ->all();

        $this->pageTitle =
            'Edit '.$project->project_name;

        $this->pageDescription = sprintf(
            'Perbarui informasi Project %s.',
            $project->project_code
        );
    }

    protected function rules(): array
    {
        return [
            'mandorId' => [
                'required',
                'integer',
                'exists:users,id',
            ],

            'projectName' => [
                'required',
                'string',
                'min:3',
                'max:255',
            ],

            'location' => [
                'required',
                'string',
                'min:3',
                'max:2000',
            ],

            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'contractNumber' => [
                'nullable',
                'string',
                'max:255',
            ],

            'contractDate' => [
                'nullable',
                'date',
            ],

            'projectBudget' => [
                'required',
                'numeric',
                'min:0',
            ],

            'startDate' => [
                'required',
                'date',
            ],

            'endDate' => [
                'required',
                'date',
                'after_or_equal:startDate',
            ],
            'workerSchedules' => ['array'],
                'workerSchedules.*' => ['array:worker_id,start_date,end_date'],
                'workerSchedules.*.worker_id' => ['required', 'integer', 'distinct'],
                'workerSchedules.*.start_date' => [
                    'required',
                    'date_format:Y-m-d',
                    'after_or_equal:startDate',
                    'before_or_equal:endDate',
                ],
                'workerSchedules.*.end_date' => [
                    'required',
                    'date_format:Y-m-d',
                    'after_or_equal:workerSchedules.*.start_date',
                    'before_or_equal:endDate',
                ],
        ];
    }

    protected function messages(): array
    {
        return [
            'mandorId.required' => 'Mandor wajib dipilih.',

            'mandorId.exists' => 'Mandor yang dipilih tidak ditemukan.',

            'projectName.required' => 'Nama Project wajib diisi.',

            'projectName.min' => 'Nama Project minimal 3 karakter.',

            'projectName.max' => 'Nama Project maksimal 255 karakter.',

            'location.required' => 'Lokasi Project wajib diisi.',

            'location.min' => 'Lokasi Project minimal 3 karakter.',

            'location.max' => 'Lokasi Project maksimal 2.000 karakter.',

            'description.max' => 'Deskripsi Project maksimal 5.000 karakter.',

            'contractNumber.max' => 'Nomor kontrak maksimal 255 karakter.',

            'contractDate.date' => 'Format tanggal kontrak tidak valid.',

            'projectBudget.required' => 'Anggaran Project wajib diisi.',

            'projectBudget.numeric' => 'Anggaran Project harus berupa angka.',

            'projectBudget.min' => 'Anggaran Project tidak boleh negatif.',

            'startDate.required' => 'Tanggal mulai wajib diisi.',

            'startDate.date' => 'Format tanggal mulai tidak valid.',

            'endDate.required' => 'Tanggal selesai wajib diisi.',

            'endDate.date' => 'Format tanggal selesai tidak valid.',

            'endDate.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',

            'workerSchedules.*.worker_id.required' => 'Pekerja wajib dipilih.',
            'workerSchedules.*.worker_id.distinct' => 'Pekerja ini sudah dipilih pada baris lain.',
            'workerSchedules.*.start_date.required' => 'Tanggal mulai penempatan wajib diisi.',
            'workerSchedules.*.start_date.after_or_equal' => 'Penempatan tidak boleh dimulai sebelum Project.',
            'workerSchedules.*.start_date.before_or_equal' => 'Tanggal mulai penempatan melewati tanggal selesai Project.',
            'workerSchedules.*.end_date.required' => 'Tanggal selesai penempatan wajib diisi.',
            'workerSchedules.*.end_date.after_or_equal' => 'Tanggal selesai penempatan tidak boleh sebelum tanggal mulai.',
            'workerSchedules.*.end_date.before_or_equal' => 'Tanggal selesai penempatan melewati tanggal selesai Project.',
        ];
    }

    public function updateProject()
    {
        $this->authorizeUpdateProject();

        /*
         * Ambil kembali kondisi terbaru Project.
         *
         * Halaman Edit mungkin sudah terbuka sebelum
         * Project diselesaikan atau dibatalkan dari
         * proses lain.
         */
        $this->project->refresh();

        abort_if(
            in_array(
                $this->project->status,
                [
                    'completed',
                    'cancelled',
                ],
                true
            ),
            409,
            'Project yang telah selesai atau dibatalkan tidak dapat diubah.'
        );

        $validated =
            $this->validate();

        $mandor = User::query()
            ->role('mandor')
            ->find(
                $validated['mandorId']
            );

        if (! $mandor) {
            $this->addError(
                'mandorId',
                'User yang dipilih bukan Mandor.'
            );

            return;
        }

        if (
            (float) $validated['projectBudget']
            > (float) $this->contractValue
        ) {
            $this->addError(
                'projectBudget',
                'Anggaran internal tidak boleh melebihi nilai kontrak.'
            );

            return;
        }

        try {
            DB::transaction(
                function () use (
                    $validated,
                    $mandor
                ): void {
                    /*
                     * Lock row Project agar status tidak berubah
                     * saat proses update berlangsung.
                     */
                    $project = Project::query()
                        ->lockForUpdate()
                        ->find(
                            $this->project->id
                        );

                    if (! $project) {
                        throw new RuntimeException(
                            'project_not_found'
                        );
                    }

                    /*
                     * Pemeriksaan kedua dilakukan setelah row
                     * berhasil di-lock untuk mencegah race condition.
                     */
                    abort_if(
                        ! in_array(
                            $project->status,
                            [
                                'planning',
                                'on_progress',
                            ],
                            true
                        ),
                        409,
                        'Project yang telah selesai atau dibatalkan tidak dapat diubah.'
                    );

                    /*
                     * Mandor hanya dapat diganti selama
                     * Project belum memiliki Task.
                     *
                     * Setelah Task operasional dibuat,
                     * Mandor lama tetap bertanggung jawab
                     * terhadap Project tersebut.
                     */
                    if (
                        (int) $project->mandor_id
                            !== (int) $mandor->id
                        && $project->tasks()->exists()
                    ) {
                        $this->addError(
                            'mandorId',
                            'Mandor tidak dapat diganti karena Project sudah memiliki Task.'
                        );

                        return;
                    }
                    $schedules = $validated['workerSchedules'];

                    $this->validateWorkerSchedules($schedules, $project->id);
                    $this->saveWorkerSchedules($project, $schedules);

                    $project->update([
                        /*
                         * client_id,
                         * project_code,
                         * contract_value,
                         * progress,
                         * dan status
                         * tidak diubah dari halaman Edit.
                         */
                        'mandor_id' => $mandor->id,

                        'project_name' => trim(
                            $validated['projectName']
                        ),

                        'location' => trim(
                            $validated['location']
                        ),

                        'description' => filled(
                            $validated['description']
                        )
                            ? trim(
                                $validated['description']
                            )
                            : null,

                        'contract_number' => filled(
                            $validated['contractNumber']
                        )
                            ? trim(
                                $validated['contractNumber']
                            )
                            : null,

                        'contract_date' => filled(
                            $validated['contractDate']
                        )
                            ? $validated['contractDate']
                            : null,

                        'project_budget' => (float) $validated['projectBudget'],

                        'start_date' => $validated['startDate'],

                        'end_date' => $validated['endDate'],
                    ]);

                    $this->project =
                        $project->fresh();
                }
            );

            /*
             * Jika terdapat error dari dalam transaction,
             * misalnya Mandor tidak boleh diganti,
             * jangan redirect dan jangan tampilkan
             * notifikasi berhasil.
             */
            if ($this->getErrorBag()->isNotEmpty()) {
                return;
            }

            session()->flash(
                'notification',
                [
                    'type' => 'update',

                    'message' => sprintf(
                        'Project %s berhasil diperbarui.',
                        $this->project->project_code
                    ),
                ]
            );

            return $this->redirectRoute(
                'owner.projects.show',
                [
                    'project' => $this->project->id,
                ]
            );
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (RuntimeException $exception) {
            $message = match (
                $exception->getMessage()
            ) {
                'project_not_found' => 'Project tidak ditemukan.',

                default => 'Project gagal diperbarui.',
            };

            $this->addError(
                'save',
                $message
            );
        } catch (Throwable $exception) {
            report($exception);

            $this->addError(
                'save',
                'Project gagal diperbarui. Silakan periksa data dan coba kembali.'
            );
        }
    }

    private function saveWorkerSchedules(Project $project, array $schedules): void
    {
        $selectedWorkerIds = array_column($schedules, 'worker_id');

        $assignmentsToEnd = $project->workerAssignments()
            ->where('status', 'active')
            ->whereNotIn('worker_id', $selectedWorkerIds)
            ->lockForUpdate()
            ->get();

        if ($assignmentsToEnd->isNotEmpty()) {
            $workerIdsToRemove = $assignmentsToEnd->pluck('worker_id');

            $hasOpenTasks = $project->tasks()
                ->whereNotIn('status', ['completed', 'cancelled'])
                ->whereHas(
                    'workers',
                    fn ($query) => $query->whereIn('users.id', $workerIdsToRemove)
                )
                ->exists();

            if ($hasOpenTasks) {
                throw ValidationException::withMessages([
                    'workerSchedules' => 'Pekerja yang masih memiliki Task terbuka tidak dapat dikeluarkan dari tim.',
                ]);
            }

            $project->workerAssignments()
                ->whereKey($assignmentsToEnd->modelKeys())
                ->update([
                    'status' => 'inactive',
                    'ended_at' => now()->toDateString(),
                ]);
        }

        foreach ($schedules as $schedule) {
            $assignment = $project->workerAssignments()->firstOrNew([
                'worker_id' => $schedule['worker_id'],
            ]);

            if (!$assignment->exists || $assignment->status !== 'active') {
                $assignment->assigned_by = Auth::id();
                $assignment->ended_at = null;
            }

            $assignment->fill([
                'status' => 'active',
                'scheduled_start_date' => $schedule['start_date'],
                'scheduled_end_date' => $schedule['end_date'],
            ])->save();
        }
    }

    public function render()
    {
        $clients = Client::query()
            ->whereKey(
                $this->project->client_id
            )
            ->get([
                'id',
                'company_name',
                'contact_person',
                'status',
            ]);

        $mandors = User::query()
            ->role('mandor')
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'email',
            ]);
        $workers = User::query()
                ->role('pekerja')
                ->where('status', 'active')
                ->orderBy('name')
                ->get(['id', 'name', 'email']);

        $selectedClient =
            $clients->first();

        return view(
            'livewire.owner.projects.edit',
            [
                'clients' => $clients,
                'mandors' => $mandors,
                'workers' => $workers,
                'selectedClient' => $selectedClient,
            ]
        );
    }

    private function authorizeUpdateProject(): void
    {
        $user =
            Auth::user();

        abort_unless(
            $user instanceof User
                && $user->can(
                    'update projects'
                ),
            403
        );
    }
}
