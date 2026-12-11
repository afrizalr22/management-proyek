@props([
    'id',
    'model',
    'label' => '',
    'options' => [],
    'placeholder' => 'Pilih data',
    'searchPlaceholder' => 'Cari data...',
    'emptyMessage' => 'Data belum tersedia.',
    'required' => false,
    'searchable' => true,
    'live' => false,
])

<div
    x-data="{
        open: false,
        search: '',
        field: @js($model),
        options: @js($options),
        placeholder: @js($placeholder),
        emptyMessage: @js($emptyMessage),
        searchable: @js($searchable),
        live: @js($live),

        get selectedId() {
            return this.$wire.$get(this.field);
        },

        get selectedLabel() {
            const selected = this.options.find(
                option =>
                    String(option.value) === String(this.selectedId)
            );

            return selected
                ? selected.label
                : this.placeholder;
        },

        get hasSelection() {
            return this.options.some(
                option =>
                    String(option.value) === String(this.selectedId)
            );
        },

        get filteredOptions() {
            const keyword = this.search.trim().toLowerCase();

            return this.options.filter(option =>
                option.label.toLowerCase().includes(keyword)
            );
        },

        toggle() {
            if (this.open) {
                this.open = false;
                return;
            }

            this.search = '';
            this.open = true;

            if (this.searchable) {
                this.$nextTick(() => {
                    this.$refs.searchInput?.focus();
                });
            }
        },

        choose(option) {
            this.$wire.$set(
                this.field,
                option.value,
                this.live
            );

            this.open = false;
            this.search = '';

            this.$refs.trigger.focus();
        }
    }"
    @click.outside="open = false"
    @keydown.escape="
        if (open) {
            $event.preventDefault();
            $event.stopPropagation();

            open = false;
            $refs.trigger.focus();
        }
    "
    class="relative min-w-0"
>
    {{-- Label --}}
    @if ($label)
        <label
            for="{{ $id }}"
            class="mb-2 block text-sm font-semibold text-gray-700"
        >
            {{ $label }}

            @if ($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    {{-- Tombol Dropdown --}}
    <button
        id="{{ $id }}"
        x-ref="trigger"
        type="button"
        @click="toggle()"
        :aria-expanded="open.toString()"
        aria-controls="{{ $id }}-dropdown"
        aria-invalid="{{ $errors->has($model) ? 'true' : 'false' }}"
        @class([
            'flex min-h-12 w-full items-center justify-between gap-3 rounded-xl border bg-white px-4 py-3 text-left text-sm outline-none transition focus:ring-4',
            'border-red-400 focus:border-red-500 focus:ring-red-100' => $errors->has($model),
            'border-gray-300 focus:border-blue-500 focus:ring-blue-100' => !$errors->has($model),
        ])
    >
        <span
            x-text="selectedLabel"
            :class="hasSelection
                ? 'text-gray-900'
                : 'text-gray-400'"
            class="min-w-0 truncate"
        ></span>

        <svg
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 20 20"
            fill="currentColor"
            class="h-5 w-5 shrink-0 text-gray-400 transition-transform"
            :class="{ 'rotate-180': open }"
            aria-hidden="true"
        >
            <path
                fill-rule="evenodd"
                d="M5.22 7.22a.75.75 0 0 1 1.06 0L10 10.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.28a.75.75 0 0 1 0-1.06Z"
                clip-rule="evenodd"
            />
        </svg>
    </button>

    {{-- Dropdown Panel --}}
    <div
        id="{{ $id }}-dropdown"
        x-show="open"
        x-cloak
        style="display: none;"
        class="absolute left-0 right-0 z-50 mt-2 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-lg"
    >
        {{-- Search --}}
        @if ($searchable)
            <div class="border-b border-gray-100 p-3">
                <input
                    x-ref="searchInput"
                    x-model="search"
                    type="search"
                    placeholder="{{ $searchPlaceholder }}"
                    aria-label="{{ $searchPlaceholder }}"
                    autocomplete="off"
                    @keydown.enter.prevent
                    class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >
            </div>
        @endif

        {{-- Options --}}
        <div class="max-h-60 overflow-y-auto p-1">
            <template
                x-for="option in filteredOptions"
                :key="option.value"
            >
                <button
                    type="button"
                    @click="choose(option)"
                    :aria-pressed="
                        (String(selectedId) === String(option.value)).toString()
                    "
                    :class="
                        String(selectedId) === String(option.value)
                            ? 'bg-blue-50 font-semibold text-blue-700'
                            : 'text-gray-700 hover:bg-gray-100'
                    "
                    class="flex w-full items-center justify-between gap-2 rounded-lg px-3 py-2.5 text-left text-sm focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500"
                >
                    <span
                        x-text="option.label"
                        class="min-w-0 break-words"
                    ></span>

                    <svg
                        x-show="
                            String(selectedId) === String(option.value)
                        "
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="2"
                        stroke="currentColor"
                        class="h-4 w-4 shrink-0 text-blue-600"
                        aria-hidden="true"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="m5 12 4 4L19 6"
                        />
                    </svg>
                </button>
            </template>

            {{-- Empty State --}}
            <p
                x-show="filteredOptions.length === 0"
                x-text="options.length === 0
                    ? emptyMessage
                    : 'Data tidak ditemukan.'"
                class="px-3 py-4 text-center text-sm text-gray-500"
            ></p>
        </div>
    </div>

    {{-- Validation --}}
    @error($model)
        <p class="mt-2 text-sm text-red-600">
            {{ $message }}
        </p>
    @enderror
</div>