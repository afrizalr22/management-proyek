@props(['clients', 'projects', 'clientId'])

<x-ui.info-card>
    <form wire:submit="save" class="space-y-5 p-5 sm:p-6">
        <h2 class="text-lg font-semibold text-gray-900">Unggah Dokumen</h2>

        <div class="grid gap-4 md:grid-cols-2">
            <label class="block text-sm font-medium text-gray-700">
                Client
                <select
                    wire:model.live="clientId"
                    class="mt-1 block w-full rounded-xl border-gray-300 text-sm"
                >
                    <option value="">Pilih Client</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}">{{ $client->company_name }}</option>
                    @endforeach
                </select>
            </label>

            <label class="block text-sm font-medium text-gray-700">
                Project (opsional)
                <select
                    wire:key="archive-project-{{ $clientId }}"
                    wire:model="projectId"
                    class="mt-1 block w-full rounded-xl border-gray-300 text-sm"
                >
                    <option value="">Pilih Project jika ada</option>
                    @foreach ($projects as $project)
                        <option value="{{ $project->id }}">{{ $project->project_name }}</option>
                    @endforeach
                </select>
            </label>

            <label class="block text-sm font-medium text-gray-700">
                Judul dokumen
                <input
                    type="text"
                    wire:model="title"
                    maxlength="255"
                    class="mt-1 block w-full rounded-xl border-gray-300 text-sm"
                >
            </label>

            <label class="block text-sm font-medium text-gray-700">
                Kategori
                <select
                    wire:model="category"
                    class="mt-1 block w-full rounded-xl border-gray-300 text-sm"
                >
                    <option value="">Pilih kategori</option>
                    <option value="Permintaan Pekerjaan">Permintaan Pekerjaan</option>
                    <option value="Dokumen Teknis">Dokumen Teknis</option>
                    <option value="Administrasi Client">Administrasi Client</option>
                    <option value="Korespondensi">Korespondensi</option>
                </select>
            </label>

            <label class="block text-sm font-medium text-gray-700">
                Tanggal dokumen (opsional)
                <input
                    type="date"
                    wire:model="documentDate"
                    class="mt-1 block w-full rounded-xl border-gray-300 text-sm"
                >
            </label>

            <label class="block text-sm font-medium text-gray-700">
                Berkas PDF, maksimal 5 MB
                <input
                    type="file"
                    wire:model="file"
                    accept=".pdf,application/pdf"
                    class="mt-1 block w-full rounded-xl border border-gray-300 bg-white text-sm text-gray-700
                        file:mr-3 file:border-0 file:bg-blue-50 file:px-4 file:py-3
                        file:font-semibold file:text-blue-700 hover:file:bg-blue-100"
                >
            </label>
        </div>

        @if ($errors->any())
            <ul class="list-disc rounded-xl bg-red-50 py-3 pl-8 pr-4 text-sm text-red-700" role="alert">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <p wire:loading wire:target="file" class="text-sm text-gray-500">
            Sedang mengunggah PDF...
        </p>

        <div class="flex flex-wrap justify-end gap-3 border-t border-gray-100 pt-4">
            <a
                href="{{ route('admin.document-archives.index') }}"
                wire:navigate
                class="rounded-xl border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50"
            >
                Batal
            </a>

            <button
                type="submit"
                wire:loading.attr="disabled"
                wire:target="file,save"
                class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 disabled:opacity-50"
            >
                Simpan Arsip
            </button>
        </div>
    </form>
</x-ui.info-card>