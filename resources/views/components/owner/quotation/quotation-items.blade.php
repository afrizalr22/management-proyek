@props([
    'items' => [],
    'subtotal' => 0,
    'totalQuantity' => 0,
])

@php
    $defaultUnitGroups = [
        'Umum' => [
        'unit' => 'Unit', 'pcs' => 'Pcs', 'set' => 'Set',
        'lot' => 'Lot', 'ls' => 'Ls (Lump Sum)', 'buah' => 'Buah',
        'pasang' => 'Pasang', 'paket' => 'Paket',
        ],
        'Ukuran dan berat' => [
        'meter' => 'Meter (m)', 'm2' => 'Meter persegi (m²)',
        'm3' => 'Meter kubik (m³)', 'cm' => 'Sentimeter (cm)',
        'mm' => 'Milimeter (mm)', 'kg' => 'Kilogram (kg)',
        'ton' => 'Ton', 'liter' => 'Liter',
        ],
        'Material dan kemasan' => [
        'batang' => 'Batang', 'lembar' => 'Lembar',
        'sak' => 'Sak', 'dus' => 'Dus', 'roll' => 'Roll',
        'pail' => 'Pail', 'drum' => 'Drum',
        ],
        'Tenaga kerja, waktu, dan angkutan' => [
        'orang' => 'Orang', 'oh' => 'Orang-hari (OH)',
        'jam' => 'Jam', 'hari' => 'Hari', 'minggu' => 'Minggu',
        'bulan' => 'Bulan', 'rit' => 'Rit',
        ],
    ];
@endphp

<x-ui.info-card>
    <div class="p-5 sm:p-6 lg:p-8">

        {{-- Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-900 sm:text-2xl">
                    Item Quotation
                </h2>

                <p class="mt-2 text-sm leading-6 text-gray-500 sm:text-base">
                    Tambahkan rincian pekerjaan, material, quantity, dan harga.
                </p>
            </div>

            <button
                type="button"
                wire:click="addItem"
                wire:loading.attr="disabled"
                wire:target="addItem"
                class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl border border-blue-200 bg-blue-50 px-4 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-100 disabled:cursor-not-allowed disabled:opacity-60"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="2"
                    stroke="currentColor"
                    class="h-4 w-4"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M12 4.5v15m7.5-7.5h-15"
                    />
                </svg>

                Tambah Item
            </button>
        </div>

        <hr class="my-6 border-gray-200 sm:my-8">

        {{-- Error item secara umum --}}
        @error('items')
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $message }}
            </div>
        @enderror

        {{-- Daftar item --}}
        <div class="space-y-6">
            @foreach ($items as $index => $item)
                @php
                    $quantity = (float) ($item['qty'] ?? 0);
                    $price = (float) ($item['price'] ?? 0);
                    $itemTotal = $quantity * $price;
                @endphp

                <section
                    wire:key="quotation-item-{{ $index }}"
                    class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-6"
                >
                    {{-- Header item --}}
                    <div class="mb-6 flex items-start justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">
                                {{ $index + 1 }}
                            </span>

                            <h3 class="font-semibold text-gray-800">
                                Item Quotation
                            </h3>
                        </div>

                        <button
                            type="button"
                            wire:click="removeItem({{ $index }})"
                            wire:loading.attr="disabled"
                            wire:target="removeItem({{ $index }})"
                            @disabled(count($items) <= 1)
                            class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-red-100 text-red-600 transition hover:bg-red-200 disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-400"
                            title="{{ count($items) <= 1
                                ? 'Minimal satu item'
                                : 'Hapus item' }}"
                            aria-label="Hapus item {{ $index + 1 }}"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                                stroke-width="2"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M19 7H5m5 4v6m4-6v6M9 7V4h6v3m-9 0 1 13h10l1-13"
                                />
                            </svg>
                        </button>
                    </div>

                    {{-- Nama item --}}
                    <div>
                        <label
                            for="item-name-{{ $index }}"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Nama Item
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            id="item-name-{{ $index }}"
                            type="text"
                            wire:model.blur="items.{{ $index }}.item_name"
                            placeholder="Contoh: Pengecoran beton K-300"
                            class="block min-h-12 w-full rounded-xl border bg-white px-4 py-3 text-sm text-gray-900 outline-none transition focus:ring-4
                                @error("items.$index.item_name")
                                    border-red-400 focus:border-red-500 focus:ring-red-100
                                @else
                                    border-gray-300 focus:border-blue-500 focus:ring-blue-100
                                @enderror"
                        >

                        @error("items.$index.item_name")
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Quantity, satuan, harga dan total --}}
                    <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-12">

                        {{-- Quantity --}}
                        <div class="xl:col-span-2">
                            <label
                                for="item-qty-{{ $index }}"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Quantity
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                id="item-qty-{{ $index }}"
                                type="text"
                                x-on:input.capture="
                                    const [angka, ...desimal] = $event.target.value.replace(/[^0-9.]/g, '').split('.')
                                    $event.target.value = desimal.length ? angka + '.' + desimal.join('') : angka
                                "
                                wire:model.live.debounce.300ms="items.{{ $index }}.qty"
                                inputmode="decimal"
                                class="block min-h-12 w-full rounded-xl border bg-white px-4 py-3 text-sm text-gray-900 outline-none transition focus:ring-4 [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none
                                    @error("items.$index.qty")
                                        border-red-400 focus:border-red-500 focus:ring-red-100
                                    @else
                                        border-gray-300 focus:border-blue-500 focus:ring-blue-100
                                    @enderror"
                            >

                            @error("items.$index.qty")
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Satuan --}}
                        <div class="xl:col-span-3">
                            <label
                                for="item-unit-{{ $index }}"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Satuan
                                <span class="text-red-500">*</span>
                            </label>
                        @php
                            $unitField = "items.$index.unit";
                            $unitGroups = $defaultUnitGroups;
                            $unitLabels = array_merge(...array_values($unitGroups));

                            $savedUnit = $item['unit'] ?? '';

                            if ($savedUnit !== '' && !isset($unitLabels[$savedUnit])) {
                                $unitGroups['Satuan tersimpan'] = [$savedUnit => $savedUnit];
                                $unitLabels[$savedUnit] = $savedUnit;
                            }
                        @endphp

                        <div
                            class="relative"
                            x-data="{
                                open: false,
                                search: '',
                                field: @js($unitField),
                                labels: @js($unitLabels),

                                matches(value, label) {
                                    const keyword = this.search.trim().toLowerCase()
                                    return `${value} ${label}`.toLowerCase().includes(keyword)
                                }
                            }"
                            x-on:click.outside="open = false"
                            x-on:keydown.escape.stop="if (open) { open = false; $refs.trigger.focus() }"
                        >
                            <button
                                type="button"
                                id="item-unit-{{ $index }}"
                                x-ref="trigger"
                                x-on:click="
                                    open = !open
                                    if (open) {
                                        search = ''
                                        $nextTick(() => $refs.unitSearch.focus())
                                    }
                                "
                                x-bind:aria-expanded="open"
                                aria-controls="item-unit-options-{{ $index }}"
                                @class([
                                    'flex min-h-12 w-full items-center justify-between gap-2 rounded-xl border bg-white px-3 py-2 text-left text-sm outline-none transition hover:border-blue-400 focus:ring-4',
                                    'border-red-400 focus:ring-red-100' => $errors->has($unitField),
                                    'border-gray-300 focus:ring-blue-100' => !$errors->has($unitField),
                                ])
                            >
                                <span x-text="labels[$wire.$get(field)] || 'Pilih satuan'"></span>

                                <svg class="h-4 w-4 shrink-0 text-gray-400" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                                </svg>
                            </button>

                            <div
                                id="item-unit-options-{{ $index }}"
                                x-show="open"
                                x-cloak
                                class="absolute left-0 z-30 mt-2 max-h-64 w-full min-w-48 overflow-y-auto rounded-xl border border-gray-200 bg-white p-2 shadow-lg"
                            >
                            <div class="sticky top-0 z-10 bg-white pb-2">
                                <input
                                    type="search"
                                    x-ref="unitSearch"
                                    x-model="search"
                                    x-on:keydown.enter.prevent
                                    placeholder="Cari satuan..."
                                    aria-label="Cari satuan"
                                    class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-blue-500"
                                >
                            </div>

                            <p
                                x-show="!Object.entries(labels).some(([value, label]) => matches(value, label))"
                                class="px-2 py-3 text-sm text-gray-500"
                            >
                                Satuan tidak ditemukan.
                            </p>
                                @foreach ($unitGroups as $group => $options)
                                    <p class="px-2 pb-1 pt-2 text-xs font-semibold text-gray-500"
                                        x-show="Object.entries(@js($options)).some(([value, label]) => matches(value, label))">
                                        {{ $group }}
                                    </p>

                                    @foreach ($options as $value => $label)
                                        <button
                                            type="button"
                                            data-value="{{ $value }}"
                                            x-show="matches($el.dataset.value, @js($label))"
                                            x-on:click="$wire.$set(field, $el.dataset.value, false); open = false; $refs.trigger.focus()"
                                            x-bind:aria-pressed="$wire.$get(field) === $el.dataset.value"
                                            x-bind:class="{ 'bg-blue-50 text-blue-700': $wire.$get(field) === $el.dataset.value }"
                                            class="flex w-full items-center justify-between gap-2 rounded-lg px-2 py-2 text-left text-sm hover:bg-blue-50 focus:bg-blue-50"
                                        >
                                            <span>{{ $label }}</span>
                                            <span x-show="$wire.$get(field) === $el.dataset.value" aria-hidden="true">✓</span>
                                        </button>
                                    @endforeach
                                @endforeach
                            </div>
                        </div>

                            @error("items.$index.unit")
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Harga satuan --}}
                        <div class="sm:col-span-1 xl:col-span-4">
                            <label
                                for="item-price-{{ $index }}"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Harga Satuan
                                <span class="text-red-500">*</span>
                            </label>

                            <div class="flex">
                                <span class="flex min-h-12 items-center rounded-l-xl border border-r-0 border-gray-300 bg-gray-100 px-4 text-sm font-medium text-gray-600">
                                    Rp
                                </span>

                                <input
                                    id="item-price-{{ $index }}"
                                    type="text"
                                    x-on:input.capture="$event.target.value = $event.target.value.replace(/[^0-9]/g, '')"
                                    wire:model.live.debounce.300ms="items.{{ $index }}.price"
                                    inputmode="numeric"
                                    placeholder="0"
                                    class="block min-h-12 w-full rounded-r-xl border bg-white px-4 py-3 text-right text-sm text-gray-900 outline-none transition focus:ring-4 [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none
                                        @error("items.$index.price")
                                            border-red-400 focus:border-red-500 focus:ring-red-100
                                        @else
                                            border-gray-300 focus:border-blue-500 focus:ring-blue-100
                                        @enderror"
                                >
                            </div>

                            @error("items.$index.price")
                                <p class="mt-2 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Total item --}}
                        <div class="sm:col-span-1 xl:col-span-3">
                            <p class="mb-2 block text-sm font-semibold text-gray-700">
                                Total
                            </p>

                            <div class="flex min-h-12 items-center justify-end rounded-xl bg-gray-100 px-4 text-sm font-semibold text-gray-800">
                                Rp {{ number_format(
                                    $itemTotal,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </div>
                        </div>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mt-6">
                        <label
                            for="item-description-{{ $index }}"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Deskripsi
                        </label>

                        <textarea
                            id="item-description-{{ $index }}"
                            wire:model.blur="items.{{ $index }}.description"
                            rows="4"
                            maxlength="2000"
                            placeholder="Jelaskan pekerjaan, material, atau lingkup item."
                            class="block w-full resize-y rounded-xl border bg-white px-4 py-3 text-sm leading-6 text-gray-900 outline-none transition focus:ring-4
                                @error("items.$index.description")
                                    border-red-400 focus:border-red-500 focus:ring-red-100
                                @else
                                    border-gray-300 focus:border-blue-500 focus:ring-blue-100
                                @enderror"
                        ></textarea>

                        @error("items.$index.description")
                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @else
                            <p class="mt-2 text-xs text-gray-500">
                                Maksimal 2.000 karakter.
                            </p>
                        @enderror
                    </div>
                </section>
            @endforeach
        </div>

        {{-- Ringkasan item --}}
        <div class="mt-8 rounded-2xl border border-gray-200 bg-gray-50 p-5 sm:p-6">
            <h3 class="text-lg font-bold text-gray-900">
                Ringkasan Item
            </h3>

            <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-3">
                <div>
                    <p class="text-sm text-gray-500">
                        Jumlah Item
                    </p>

                    <p class="mt-1 text-xl font-bold text-gray-900">
                        {{ count($items) }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">
                        Total Quantity
                    </p>

                    <p class="mt-1 text-xl font-bold text-gray-900">
                        {{ number_format(
                            (float) $totalQuantity,
                            2,
                            ',',
                            '.'
                        ) }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">
                        Subtotal
                    </p>

                    <p class="mt-1 text-xl font-bold text-blue-600">
                        Rp {{ number_format(
                            (float) $subtotal,
                            0,
                            ',',
                            '.'
                        ) }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-ui.info-card>