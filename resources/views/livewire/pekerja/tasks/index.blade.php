<div class="space-y-6">
    <div
        x-data="{
            showNotification: false,
            notificationMessage: '',
            showToast(message) {
                this.notificationMessage = message;
                this.showNotification = true;

                setTimeout(() => {
                    this.showNotification = false;
                }, 4000);
            }
        }"
        x-on:task-started.window="showToast($event.detail.message)"
        x-cloak
        x-show="showNotification"
        x-transition
        class="flex items-start justify-between gap-4 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-700"
        role="alert"
    >
        <p class="font-medium" x-text="notificationMessage"></p>

        <button
            type="button"
            x-on:click="showNotification = false"
            class="rounded-lg p-1 transition hover:bg-emerald-100"
            aria-label="Tutup notifikasi"
        >
            &times;
        </button>
    </div>

    <x-pekerja.task.page-header
        :worker="$worker"
    />

    <x-pekerja.task.task-statistics
        :statistics="$statistics"
    />

    <x-pekerja.task.task-toolbar
        :search="$search"
        :status="$status"
        :priority="$priority"
        :sort="$sort"
    />

    <x-pekerja.task.task-list
        :tasks="$tasks"
    />
</div>