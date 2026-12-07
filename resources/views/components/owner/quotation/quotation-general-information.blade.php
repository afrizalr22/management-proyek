@props([
    'clients' => [],
    'selectedClient' => null,
    'quotationNumber' => '',
    'quotationDate' => '',
])

<x-ui.info-card>
    <div class="p-5 sm:p-6 lg:p-8">

        {{-- Header --}}
        <div>
            <h2 class="text-xl font-bold text-gray-900 sm:text-2xl">
                Informasi Umum
            </h2>

            <p class="mt-2 text-sm leading-6 text-gray-500 sm:text-base">
                Tentukan client, tanggal quotation, dan informasi calon proyek.
            </p>
        </div>

        <hr class="my-6 border-gray-200 sm:my-8">

        <div class="space-y-6">

            {{-- Client --}}
    <div
        x-data="{
            open: false,
            search: '',
            selectedId: $wire.entangle('clientId').live,

            clients: @js(
                collect($clients)->map(fn ($client) => [
                    'id' => $client->id,
                    'label' => $client->company_name
                        . ' — '
                        . $client->contact_person,
                ])->values()
            ),

            get selectedLabel() {
                const client = this.clients.find(
                    client => String(client.id) === String(this.selectedId)
                );

                return client ? client.label : 'Pilih client';
            },

            get filteredClients() {
                const keyword = this.search.trim().toLowerCase();

                return this.clients.filter(client =>
                    client.label.toLowerCase().includes(keyword)
                );
            },

            toggle() {
                if (this.open) {
                    this.open = false;
                    return;
                }

                this.search = '';
                this.open = true;

                this.$nextTick(() => this.$refs.clientSearch.focus());
            },

            choose(client) {
                this.selectedId = client.id;
                this.open = false;
                this.search = '';

                this.$refs.clientButton.focus();
            }
        }"
        @click.outside="open = false"
        @keydown.escape.prevent.stop="
            open = false;
            $refs.clientButton.focus();
        "
        class="relative"
    >
        <label
            for="clientId"
            class="mb-2 block text-sm font-semibold text-gray-700"
        >
            Client
            <span class="text-red-500">*</span>
        </label>

        {{-- Kolom pilihan client --}}
        <button
            id="clientId"
            x-ref="clientButton"
            type="button"
            @click="toggle()"
            :aria-expanded="open.toString()"
            aria-controls="quotation-client-dropdown"
            @class([
                'flex min-h-12 w-full items-center justify-between gap-3 rounded-xl border bg-white px-4 py-3 text-left text-sm outline-none transition focus:ring-4',
                'border-red-400 focus:border-red-500 focus:ring-red-100' => $errors->has('clientId'),
                'border-gray-300 focus:border-blue-500 focus:ring-blue-100' => ! $errors->has('clientId'),
            ])
        >
            <span
                x-text="selectedLabel"
                :class="selectedId ? 'text-gray-900' : 'text-gray-400'"
                class="truncate"
            ></span>

            <svg
                class="h-5 w-5 shrink-0 text-gray-400 transition-transform"
                :class="{ 'rotate-180': open }"
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 20 20"
                fill="currentColor"
                aria-hidden="true"
            >
                <path
                    fill-rule="evenodd"
                    d="M5.22 7.22a.75.75 0 0 1 1.06 0L10 10.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.28a.75.75 0 0 1 0-1.06Z"
                    clip-rule="evenodd"
                />
            </svg>
        </button>

        {{-- Dropdown: pencarian dan pilihan dalam satu komponen --}}
        <div
            id="quotation-client-dropdown"
            x-show="open"
            x-cloak
            class="absolute left-0 right-0 z-50 mt-2 overflow-hidden
                rounded-xl border border-gray-200 bg-white shadow-lg"
        >
            <div class="border-b border-gray-100 p-3">
                <input
                    x-ref="clientSearch"
                    x-model="search"
                    type="search"
                    placeholder="Cari perusahaan atau contact person..."
                    aria-label="Cari client"
                    autocomplete="off"
                    class="block w-full rounded-lg border border-gray-300
                        px-3 py-2 text-sm outline-none
                        focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >
            </div>

            <div class="max-h-60 overflow-y-auto p-1">
                <template
                    x-for="client in filteredClients"
                    :key="client.id"
                >
                    <button
                        type="button"
                        @click="choose(client)"
                        :aria-pressed="
                            (String(selectedId) === String(client.id)).toString()
                        "
                        :class="
                            String(selectedId) === String(client.id)
                                ? 'bg-blue-50 font-semibold text-blue-700'
                                : 'text-gray-700 hover:bg-gray-100'
                        "
                        class="block w-full rounded-lg px-3 py-2.5
                            text-left text-sm focus:outline-none
                            focus:ring-2 focus:ring-inset focus:ring-blue-500"
                        x-text="client.label"
                    ></button>
                </template>

                <p
                    x-show="filteredClients.length === 0"
                    class="px-3 py-4 text-center text-sm text-gray-500"
                >
                    Client tidak ditemukan.
                </p>
            </div>
        </div>

        @error('clientId')
            <p class="mt-2 text-sm text-red-600">
                {{ $message }}
            </p>
        @else
            <p class="mt-2 text-xs text-gray-500">
                Hanya client berstatus Lead atau Aktif yang dapat dipilih.
            </p>
        @enderror
    </div>

            {{-- Nomor dan status --}}
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                {{-- Nomor quotation --}}
                <div>
                    <label
                        for="quotationNumber"
                        class="mb-2 block text-sm font-semibold text-gray-700"
                    >
                        Nomor Quotation
                    </label>

                    <input
                        id="quotationNumber"
                        type="text"
                        value="{{ $quotationNumber }}"
                        readonly
                        class="block min-h-12 w-full cursor-not-allowed rounded-xl border border-gray-200 bg-gray-100 px-4 py-3 text-sm font-medium text-gray-600 outline-none"
                    >

                    <p class="mt-2 text-xs text-gray-500">
                        Nomor quotation dibuat otomatis oleh sistem.
                    </p>
                </div>

                {{-- Status --}}
                <div>
                    <p class="mb-2 block text-sm font-semibold text-gray-700">
                        Status
                    </p>

                    <div class="flex min-h-12 w-full items-center rounded-xl border border-yellow-200 bg-yellow-50 px-4 py-3">
                        <x-ui.badge color="yellow">
                            Draft
                        </x-ui.badge>
                    </div>

                    <p class="mt-2 text-xs text-gray-500">
                        Quotation baru disimpan dengan status Draft.
                    </p>
                </div>
            </div>

            {{-- Tanggal --}}
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                {{-- Tanggal quotation --}}
                <div>
                    <label
                        for="quotationDate"
                        class="mb-2 block text-sm font-semibold text-gray-700"
                    >
                        Tanggal Quotation
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        id="quotationDate"
                        type="date"
                        wire:model.blur="quotationDate"
                        @class([
                        'block min-h-12 w-full rounded-xl border bg-white px-4 py-3 text-sm text-gray-900 outline-none transition focus:ring-4',
                        'border-red-400 focus:border-red-500 focus:ring-red-100' => $errors->has('quotationDate'),
                        'border-gray-300 focus:border-blue-500 focus:ring-blue-100' => ! $errors->has('quotationDate'),
                    ])

                    @error('quotationDate')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Berlaku sampai --}}
                <div>
                    <label
                        for="validUntil"
                        class="mb-2 block text-sm font-semibold text-gray-700"
                    >
                        Berlaku Sampai
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        id="validUntil"
                        type="date"
                        wire:model.blur="validUntil"
                        min="{{ $quotationDate ?: now()->format('Y-m-d') }}"
                        @class([
                            'block min-h-12 w-full rounded-xl border bg-white px-4 py-3 text-sm text-gray-900 outline-none transition focus:ring-4',
                            'border-red-400 focus:border-red-500 focus:ring-red-100' => $errors->has('validUntil'),
                            'border-gray-300 focus:border-blue-500 focus:ring-blue-100' => ! $errors->has('validUntil'),
                        ])

                    @error('validUntil')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @else
                        <p class="mt-2 text-xs text-gray-500">
                            Batas waktu client memberikan keputusan.
                        </p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Informasi client --}}
        <div class="mt-8 sm:mt-10">
            <h3 class="text-lg font-bold text-gray-900 sm:text-xl">
                Informasi Client
            </h3>

            <p class="mt-2 text-sm text-gray-500">
                Data berikut diambil dari client yang dipilih.
            </p>

            <hr class="my-5 border-gray-200 sm:my-6">

            @if ($selectedClient)
                <div class="rounded-2xl border border-blue-200 bg-blue-50/40 p-5 sm:p-6">
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        {{-- Perusahaan --}}
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Perusahaan
                            </p>

                            <p class="mt-1 break-words font-semibold text-gray-900">
                                {{ $selectedClient->company_name }}
                            </p>
                        </div>

                        {{-- Contact person --}}
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Contact Person
                            </p>

                            <p class="mt-1 break-words font-semibold text-gray-900">
                                {{ $selectedClient->contact_person }}
                            </p>
                        </div>

                        {{-- Telepon --}}
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Telepon
                            </p>

                            <p class="mt-1 break-words font-semibold text-gray-900">
                                {{ $selectedClient->phone ?: '-' }}
                            </p>
                        </div>

                        {{-- Email --}}
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Email
                            </p>

                            <p class="mt-1 break-all font-semibold text-gray-900">
                                {{ $selectedClient->email ?: '-' }}
                            </p>
                        </div>

                        {{-- Kota --}}
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Kota
                            </p>

                            <p class="mt-1 break-words font-semibold text-gray-900">
                                {{ $selectedClient->city ?: '-' }}
                            </p>
                        </div>

                        {{-- Status --}}
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Status Client
                            </p>

                            <div class="mt-2">
                                @if ($selectedClient->status === 'active')
                                    <x-ui.badge color="green">
                                        Aktif
                                    </x-ui.badge>
                                @elseif ($selectedClient->status === 'lead')
                                    <x-ui.badge color="yellow">
                                        Lead
                                    </x-ui.badge>
                                @else
                                    <x-ui.badge color="red">
                                        Nonaktif
                                    </x-ui.badge>
                                @endif
                            </div>
                        </div>

                        {{-- Alamat --}}
                        <div class="md:col-span-2">
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Alamat
                            </p>

                            <p class="mt-1 whitespace-pre-line break-words text-sm leading-6 text-gray-700">
                                {{ $selectedClient->address ?: '-' }}
                            </p>
                        </div>
                    </div>
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-gray-300 bg-gray-50 px-5 py-10 text-center">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.5"
                        stroke="currentColor"
                        class="mx-auto h-10 w-10 text-gray-300"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"
                        />
                    </svg>

                    <p class="mt-3 font-semibold text-gray-700">
                        Client belum dipilih
                    </p>

                    <p class="mt-1 text-sm text-gray-500">
                        Pilih client untuk menampilkan informasi lengkapnya.
                    </p>
                </div>
            @endif
        </div>

        {{-- Informasi proyek --}}
        <div class="mt-8 sm:mt-10">
            <h3 class="text-lg font-bold text-gray-900 sm:text-xl">
                Informasi Proyek
            </h3>

            <p class="mt-2 text-sm text-gray-500">
                Proyek akan dibuat setelah quotation disetujui.
            </p>

            <hr class="my-5 border-gray-200 sm:my-6">

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                {{-- Nama calon proyek --}}
                <div>
                    <label
                        for="projectName"
                        class="mb-2 block text-sm font-semibold text-gray-700"
                    >
                        Nama Proyek
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        id="projectName"
                        type="text"
                        wire:model.blur="projectName"
                        placeholder="Contoh: Renovasi Gedung Kantor"
                        @class([
                        'block min-h-12 w-full rounded-xl border bg-white px-4 py-3 text-sm text-gray-900 outline-none transition focus:ring-4',
                        'border-red-400 focus:border-red-500 focus:ring-red-100' => $errors->has('projectName'),
                        'border-gray-300 focus:border-blue-500 focus:ring-blue-100' => ! $errors->has('projectName'),
                    ])

                    @error('projectName')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Lokasi --}}
                <div>
                    <label
                        for="projectLocation"
                        class="mb-2 block text-sm font-semibold text-gray-700"
                    >
                        Lokasi Proyek
                    </label>

                    <input
                        id="projectLocation"
                        type="text"
                        wire:model.blur="projectLocation"
                        placeholder="Contoh: Jakarta Selatan"
                        @class([
                            'block min-h-12 w-full rounded-xl border bg-white px-4 py-3 text-sm text-gray-900 outline-none transition focus:ring-4',
                            'border-red-400 focus:border-red-500 focus:ring-red-100' => $errors->has('projectLocation'),
                            'border-gray-300 focus:border-blue-500 focus:ring-blue-100' => ! $errors->has('projectLocation'),
                        ])

                    @error('projectLocation')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>
        </div>
    </div>
</x-ui.info-card>