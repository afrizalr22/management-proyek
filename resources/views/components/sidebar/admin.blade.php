
<div class="flex h-full min-h-0 flex-col overflow-hidden bg-white">
    {{-- Logo --}}
    <x-sidebar.logo
        :href="route('owner.users.index')"
        panel="Admin Panel"
    />

    {{-- Navigasi --}}
    <nav
        class="min-h-0 flex-1 space-y-4 overflow-y-auto overscroll-contain px-3 py-4"
        aria-label="Navigasi Admin"
    >
        <x-sidebar.group label="Administrasi">
            <x-sidebar.item
                :href="route('owner.users.index')"
                :active="request()->routeIs('owner.users.*', 'admin.users.*')"
            >
                <x-slot:icon>
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor"
                        class="h-5 w-5"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM3.75 20.25a8.25 8.25 0 0 1 16.5 0M18 8.25a3 3 0 0 1 0 6M20.25 20.25a6 6 0 0 0-3.25-5.33"
                        />
                    </svg>
                </x-slot:icon>

                User Management
            </x-sidebar.item>

            <x-sidebar.item
                :href="route('owner.clients.index')"
                :active="request()->routeIs('owner.clients.*')"
            >
                <x-slot:icon>
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor"
                        class="h-5 w-5"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0"
                        />
                    </svg>
                </x-slot:icon>

                Client
            </x-sidebar.item>

            <x-sidebar.item
                :href="route('admin.document-archives.index')"
                :active="request()->routeIs('admin.document-archives.*')"
            >
                <x-slot:icon>
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor"
                        class="h-5 w-5"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M3 7.5V6a2.25 2.25 0 0 1 2.25-2.25h4.5l3 3h6A2.25 2.25 0 0 1 21 9v9a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18V7.5ZM3 9h18"
                        />
                    </svg>
                </x-slot:icon>

                Arsip Dokumen
            </x-sidebar.item>

            <x-sidebar.item
                :href="route('admin.worker-schedules.index')"
                :active="request()->routeIs('admin.worker-schedules.*')"
            >
                <x-slot:icon>
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor"
                        class="h-5 w-5"
                    >
                        <rect
                            x="3.75"
                            y="5.25"
                            width="16.5"
                            height="15"
                            rx="2.25"
                        />

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M7.5 3v4.5M16.5 3v4.5M3.75 10.5h16.5M8.25 14.25h1.5M14.25 14.25h1.5M8.25 17.25h1.5M14.25 17.25h1.5"
                        />
                    </svg>
                </x-slot:icon>

                Rekap Jadwal Pekerja
            </x-sidebar.item>
        </x-sidebar.group>
    </nav>

    {{-- Menu akun --}}
    <div class="shrink-0 border-t border-gray-200 bg-white px-3 py-3">
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button
                type="submit"
                class="group flex min-h-11 w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm font-semibold text-red-600 transition hover:bg-red-50"
            >
                <span class="flex h-5 w-5 shrink-0 items-center justify-center text-red-400 transition group-hover:text-red-600">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor"
                        class="h-5 w-5"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l3-3m-3 3 3 3m0-3H21"
                        />
                    </svg>
                </span>

                <span>Logout</span>
            </button>
        </form>
    </div>
</div>
