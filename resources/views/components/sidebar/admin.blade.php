<div class="flex h-full min-h-0 flex-col overflow-hidden bg-white">
    <x-sidebar.logo
        :href="route('owner.users.index')"
        panel="Admin Panel"
    />

    <nav
        class="min-h-0 flex-1 space-y-4 overflow-y-auto overscroll-contain px-3 py-4"
        aria-label="Navigasi Admin"
    >
        <x-sidebar.group label="Administrasi">
            <x-sidebar.item
                :href="route('owner.users.index')"
                :active="request()->routeIs('owner.users.*')"
            >
                User Management
            </x-sidebar.item>

            <x-sidebar.item
                :href="route('owner.clients.index')"
                :active="request()->routeIs('owner.clients.*')"
            >
                Client
            </x-sidebar.item>

            <x-sidebar.item
                :href="route('admin.document-archives.index')"
                :active="request()->routeIs('admin.document-archives.*')"
            >
                Arsip Dokumen
            </x-sidebar.item>

            <x-sidebar.item
                :href="route('admin.worker-schedules.index')"
                :active="request()->routeIs('admin.worker-schedules.*')"
            >
                Rekap Jadwal Pekerja
            </x-sidebar.item>
        </x-sidebar.group>
    </nav>

    <div class="shrink-0 border-t border-gray-200 bg-white px-3 py-3">
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button
                type="submit"
                class="flex min-h-11 w-full items-center rounded-xl px-3 py-2.5 text-left text-sm font-semibold text-red-600 transition hover:bg-red-50"
            >
                Logout
            </button>
        </form>
    </div>
</div>