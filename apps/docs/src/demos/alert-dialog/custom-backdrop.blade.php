{{-- Triangle Exclamation icon from Gravity UI Icons 2.23.1. See NOTICE. --}}
<x-jds::alert-dialog>
    <x-jds::button variant="danger">Delete Account</x-jds::button>
    <x-jds::alert-dialog.backdrop variant="blur" class="demo-alert-backdrop">
        <x-jds::alert-dialog.container>
            <x-jds::alert-dialog.dialog class="demo-alert-width">
                <x-jds::alert-dialog.close-trigger />
                <x-jds::alert-dialog.header style="align-items:center; text-align:center">
                    <x-jds::alert-dialog.icon status="danger">
                        <svg viewBox="0 0 16 16" width="20" height="20" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" d="M7.134 2.994 2.217 11.5a1 1 0 0 0 .866 1.5h9.834a1 1 0 0 0 .866-1.5L8.866 2.993a1 1 0 0 0-1.732 0m3.03-.75c-.962-1.665-3.366-1.665-4.329 0L.918 10.749c-.963 1.666.24 3.751 2.165 3.751h9.834c1.925 0 3.128-2.085 2.164-3.751zM8 5a.75.75 0 0 1 .75.75v2a.75.75 0 0 1-1.5 0v-2A.75.75 0 0 1 8 5m1 5.75a1 1 0 1 1-2 0 1 1 0 0 1 2 0" /></svg>
                    </x-jds::alert-dialog.icon>
                    <x-jds::alert-dialog.heading>Permanently delete your account?</x-jds::alert-dialog.heading>
                </x-jds::alert-dialog.header>
                <x-jds::alert-dialog.body>
                    <p>All your data, settings, and content will be permanently removed. You can’t undo this action.</p>
                </x-jds::alert-dialog.body>
                <x-jds::alert-dialog.footer class="demo-alert-backdrop-actions">
                    <x-jds::button slot="close">Keep Account</x-jds::button>
                    <x-jds::button slot="close" variant="danger">Delete Forever</x-jds::button>
                </x-jds::alert-dialog.footer>
            </x-jds::alert-dialog.dialog>
        </x-jds::alert-dialog.container>
    </x-jds::alert-dialog.backdrop>
</x-jds::alert-dialog>

<style>
    @media (min-width: 40rem) {
        .demo-alert-width { max-width: 420px; }
    }
    .demo-alert-backdrop {
        --demo-alert-red: oklch(.258 .092 26.042);
        --demo-alert-red-start: 90%;
        --demo-alert-red-middle: 50%;
        background: linear-gradient(to top in oklab,
            color-mix(in oklab, var(--demo-alert-red) var(--demo-alert-red-start), transparent),
            color-mix(in oklab, var(--demo-alert-red) var(--demo-alert-red-middle), transparent),
            transparent);
    }
    [data-jds-theme="dark"] .demo-alert-backdrop {
        --demo-alert-red-start: 95%;
        --demo-alert-red-middle: 60%;
    }
    .demo-alert-backdrop-actions { flex-direction: column-reverse; align-items: stretch; }
    .demo-alert-backdrop-actions .jds-button { width: 100%; }
</style>
