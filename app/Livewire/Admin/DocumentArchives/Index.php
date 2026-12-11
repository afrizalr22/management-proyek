<?php

namespace App\Livewire\Admin\DocumentArchives;

use App\Models\Client;
use App\Models\DocumentArchive;
use App\Models\Project;
use App\Models\User;
use App\Models\Invoice;
use App\Models\Quotation;
use App\Models\WorkCompletionReport;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Livewire\Attributes\Locked;
use RuntimeException;
use Throwable;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;


class Index extends Component
{
    use WithFileUploads, WithPagination;

    public string $clientId = '';
    public string $projectId = '';
    public string $title = '';
    public string $category = '';
    public string $documentDate = '';
    /** @var TemporaryUploadedFile|null */
    public $file = null;

    #[Locked]
    public string $section = 'uploads';

    public string $search = '';

  public function updatedSearch(): void
    {
        $this->resetPage();
        $this->resetPage('quotationPage');
        $this->resetPage('invoicePage');
        $this->resetPage('bappPage');
    }

    private function authorizeAdmin(): void
    {
        $admin = Auth::user();

        abort_unless(
            $admin instanceof User && $admin->hasRole('admin'),
            403
        );
    }

    public function mount(): void
    {
        $this->authorizeAdmin();

        $this->section = match (request()->route()?->getName()) {
            'admin.document-archives.upload' => 'upload',
            'admin.document-archives.quotations.index' => 'quotations',
            'admin.document-archives.bapp.index' => 'bapp',
            'admin.document-archives.invoices.index' => 'invoices',
            default => 'uploads',
        };
    }

    public function updatedClientId(): void
    {
        $this->reset('projectId');
        $this->resetValidation('projectId');
    }

    public function save(): void
    {
        $admin = Auth::user();

        abort_unless(
            $admin instanceof User && $admin->hasRole('admin'),
            403
        );

        abort_unless($this->section === 'upload', 403);

        $validated = $this->validate([
            'clientId' => ['required', 'integer', 'exists:clients,id'],
            'projectId' => [
                'nullable',
                'integer',
                Rule::exists('projects', 'id')->where('client_id', $this->clientId),
            ],
            'title' => ['required', 'string', 'max:255'],
            'category' => [
                'required',
                Rule::in(['Permintaan Pekerjaan', 'Dokumen Teknis', 'Administrasi Client', 'Korespondensi']),
            ],
            'documentDate' => ['nullable', 'date'],
            'file' => ['required', 'file', 'mimes:pdf', 'max:5120'],
        ], [
            'clientId.required' => 'Pilih Client terlebih dahulu.',
            'title.required' => 'Judul dokumen wajib diisi.',
            'category.required' => 'Kategori dokumen wajib dipilih.',
            'projectId.exists' => 'Project yang dipilih harus milik Client tersebut.',
            'file.required' => 'Pilih dokumen PDF untuk diunggah.',
            'file.mimes' => 'Dokumen harus berformat PDF.',
            'file.max' => 'Ukuran dokumen maksimal 5 MB.',
        ]);

        $path = null;

        try {
            $path = $validated['file']->store('document-archives', 'local');

            if ($path === false) {
                throw new RuntimeException('Berkas arsip gagal disimpan.');
            }

            DocumentArchive::create([
                'client_id' => $validated['clientId'],
                'project_id' => $validated['projectId'] ?: null,
                'uploaded_by' => $admin->id,
                'title' => trim($validated['title']),
                'category' => $validated['category'],
                'document_date' => $validated['documentDate'] ?: null,
                'original_name' => $validated['file']->getClientOriginalName(),
                'file_path' => $path,
            ]);
        } catch (Throwable $exception) {
            if (is_string($path)) {
                Storage::disk('local')->delete($path);
            }

            report($exception);
            $this->addError('file', 'Dokumen gagal disimpan. Silakan coba kembali.');

            return;
        }

        $this->reset('clientId', 'projectId', 'title', 'category', 'documentDate', 'file');
        $this->resetPage();
        session()->flash('archiveSuccess', 'Dokumen berhasil diarsipkan.');
        $this->redirectRoute('admin.document-archives.index', navigate: true);
    }

    public function render()
    {
        $this->authorizeAdmin();

        $search = trim($this->search);
        $keyword = '%'.$search.'%';
        return view('livewire.admin.document-archives.index', [
            'clients' => Client::query()->orderBy('company_name')->get(['id', 'company_name']),
            'projects' => filled($this->clientId)
                ? Project::query()
                    ->where('client_id', $this->clientId)
                    ->orderBy('project_name')
                    ->get(['id', 'project_name'])
                : collect(),
            'archives' => DocumentArchive::query()
                ->with(['client:id,company_name', 'project:id,project_name'])
                ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                    ->where('title', 'like', $keyword)
                    ->orWhere('original_name', 'like', $keyword)
                    ->orWhereHas('client', fn ($client) => $client
                        ->where('company_name', 'like', $keyword))
                    ->orWhereHas('project', fn ($project) => $project
                        ->where('project_name', 'like', $keyword))
                ))
                ->latest('id')
                ->paginate(10),

            'quotations' => Quotation::query()
                ->with('project:id,project_name')
                ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                    ->where('quotation_number', 'like', $keyword)
                    ->orWhere('client_name', 'like', $keyword)
                    ->orWhereHas('project', fn ($project) => $project
                        ->where('project_name', 'like', $keyword))
                ))
                ->latest('id')
                ->paginate(10, ['*'], 'quotationPage'),

            'bapps' => WorkCompletionReport::query()
    ->with([
        'project:id,client_id,project_code,project_name',
        'project.client:id,company_name',
    ])
    ->when($search !== '', fn ($query) => $query
        ->where(fn ($query) => $query
            ->where('report_number', 'like', $keyword)
            ->orWhere('document_data->project_code', 'like', $keyword)
            ->orWhere('document_data->project_name', 'like', $keyword)
            ->orWhere('document_data->client_name', 'like', $keyword)
            ->orWhereHas('project', fn ($project) => $project
                ->where('project_name', 'like', $keyword)
                ->orWhere('project_code', 'like', $keyword))
            ->orWhereHas('project.client', fn ($client) => $client
                ->where('company_name', 'like', $keyword))
        )
    )
    ->latest('id')
    ->paginate(10, ['*'], 'bappPage'),

            'invoices' => Invoice::query()
                ->with('project:id,project_name')
                ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query
                    ->where('invoice_number', 'like', $keyword)
                    ->orWhere('client_name', 'like', $keyword)
                    ->orWhereHas('project', fn ($project) => $project
                        ->where('project_name', 'like', $keyword))
                ))
                ->latest('id')
                ->paginate(10, ['*'], 'invoicePage'),
        ]);
    }
}