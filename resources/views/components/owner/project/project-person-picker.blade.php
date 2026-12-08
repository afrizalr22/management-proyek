@props([
    'id',
    'field',
    'people',
    'placeholder',
    'displayField' => 'name',
    'live' => false,
    'allLabel' => null,
])

@php
    $options = $people->map(fn ($person) => [
        'id' => (int) $person->id,
        'name' => $person->{$displayField},
    ])->values()->all();
@endphp

<div
    class="relative"
    x-data="{
        open: false,
        search: '',
        field: @js($field),
        options: @js($options),
        live: @js($live),

        get selectedId() {
            return Number(this.$wire.$get(this.field))
        },

        get filteredOptions() {
            const keyword = this.search.trim().toLowerCase()
            return this.options.filter(person =>
                person.name.toLowerCase().includes(keyword)
            )
        },

        close() {
            this.open = false
        },

        choose(person) {
            this.$wire.$set(this.field, person.id, this.live)
            this.close()
            this.$refs.trigger.focus()
        }
    }"
    x-on:click.outside="close()"
    x-on:keydown.escape.stop="if (open) { close(); $refs.trigger.focus() }"
>
    <button
        id="{{ $id }}"
        type="button"
        x-ref="trigger"
        x-on:click="
            open = !open
            if (open) {
                search = ''
                $nextTick(() => $refs.search.focus())
            }
        "
        x-bind:aria-expanded="open"
        aria-controls="{{ $id }}-options"
        @class([
            'flex min-h-12 w-full items-center justify-between gap-3 rounded-xl border bg-white px-4 py-3 text-left text-sm font-medium text-gray-800 transition hover:border-blue-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500',
            'border-red-400' => $errors->has($field),
            'border-gray-300' => !$errors->has($field),
        ])
    >
        <span
            class="truncate"
            data-placeholder="{{ $placeholder }}"
            x-text="options.find(person => person.id === selectedId)?.name ?? $el.dataset.placeholder"
        ></span>

        <svg
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            class="h-4 w-4 shrink-0 text-gray-400"
            aria-hidden="true"
        >
            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
        </svg>
    </button>

    <div
        id="{{ $id }}-options"
        x-show="open"
        x-cloak
        class="absolute inset-x-0 z-30 mt-2 rounded-xl border border-gray-200 bg-white p-2 shadow-lg"
    >
        <input
            type="search"
            x-ref="search"
            x-model="search"
            x-on:keydown.enter.prevent
            placeholder="Cari nama..."
            aria-label="Cari nama"
            class="mb-2 block w-full rounded-lg border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-blue-500"
        >

        <div class="max-h-56 space-y-1 overflow-y-auto">
            @if ($allLabel)
            <button
                type="button"
                x-show="search.trim() === ''"
                x-on:click="
                    $wire.clearScheduleFilter(field)
                    close()
                    $refs.trigger.focus()
                "
                x-bind:aria-pressed="selectedId === 0"
                class="block w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-gray-700 hover:bg-blue-50 focus-visible:bg-blue-50"
            >
                {{ $allLabel }}
            </button>
        @endif
            <template x-for="person in filteredOptions" :key="person.id">
                <button
                    type="button"
                    x-on:click="choose(person)"
                    x-bind:aria-pressed="person.id === selectedId"
                    x-bind:class="{ 'bg-blue-50 text-blue-700': person.id === selectedId }"
                    class="flex w-full items-center justify-between gap-2 rounded-lg px-3 py-2 text-left text-sm hover:bg-blue-50 focus-visible:bg-blue-50"
                >
                    <span x-text="person.name"></span>
                    <span x-show="person.id === selectedId" aria-hidden="true">✓</span>
                </button>
            </template>

            <p x-show="filteredOptions.length === 0" class="px-3 py-2 text-sm text-gray-500">
                Nama tidak ditemukan.
            </p>
        </div>
    </div>
</div>