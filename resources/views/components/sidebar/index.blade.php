<div class="h-full min-h-0 overflow-hidden">
    @auth
        @role('owner')
            <x-sidebar.owner />
        @endrole
        @role('admin')
            <x-sidebar.admin />
        @endrole
        @role('mandor')
            <x-sidebar.mandor />
        @endrole

        @role('pekerja')
            <x-sidebar.pekerja />
        @endrole
    @endauth
</div>