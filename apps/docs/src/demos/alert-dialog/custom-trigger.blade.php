{{-- Trash Bin icon from Gravity UI Icons 2.23.1. See NOTICE. --}}
<x-jds::alert-dialog>
    <x-jds::alert-dialog.trigger class="demo-alert-trigger">
        <span class="demo-alert-trigger-icon"><svg viewBox="0 0 16 16" width="24" height="24" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" d="M9 2H7a.5.5 0 0 0-.5.5V3h3v-.5A.5.5 0 0 0 9 2m2 1v-.5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2V3H2.251a.75.75 0 0 0 0 1.5h.312l.317 7.625A3 3 0 0 0 5.878 15h4.245a3 3 0 0 0 2.997-2.875l.318-7.625h.312a.75.75 0 0 0 0-1.5zm.936 1.5H4.064l.315 7.562A1.5 1.5 0 0 0 5.878 13.5h4.245a1.5 1.5 0 0 0 1.498-1.438zm-6.186 2v5a.75.75 0 0 0 1.5 0v-5a.75.75 0 0 0-1.5 0m3.75-.75a.75.75 0 0 1 .75.75v5a.75.75 0 0 1-1.5 0v-5a.75.75 0 0 1 .75-.75" /></svg></span>
        <span class="demo-alert-trigger-copy">
            <strong>Delete Item</strong>
            <span>Permanently remove this item</span>
        </span>
    </x-jds::alert-dialog.trigger>
    <x-jds::alert-dialog.backdrop>
        <x-jds::alert-dialog.container>
            <x-jds::alert-dialog.dialog class="demo-alert-width">
                <x-jds::alert-dialog.close-trigger />
                <x-jds::alert-dialog.header>
                    <x-jds::alert-dialog.icon status="danger">
                        <svg viewBox="0 0 16 16" width="20" height="20" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" d="M9 2H7a.5.5 0 0 0-.5.5V3h3v-.5A.5.5 0 0 0 9 2m2 1v-.5a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2V3H2.251a.75.75 0 0 0 0 1.5h.312l.317 7.625A3 3 0 0 0 5.878 15h4.245a3 3 0 0 0 2.997-2.875l.318-7.625h.312a.75.75 0 0 0 0-1.5zm.936 1.5H4.064l.315 7.562A1.5 1.5 0 0 0 5.878 13.5h4.245a1.5 1.5 0 0 0 1.498-1.438zm-6.186 2v5a.75.75 0 0 0 1.5 0v-5a.75.75 0 0 0-1.5 0m3.75-.75a.75.75 0 0 1 .75.75v5a.75.75 0 0 1-1.5 0v-5a.75.75 0 0 1 .75-.75" /></svg>
                    </x-jds::alert-dialog.icon>
                    <x-jds::alert-dialog.heading>Delete this item?</x-jds::alert-dialog.heading>
                </x-jds::alert-dialog.header>
                <x-jds::alert-dialog.body>
                    <p>Use <code>&lt;x-jds::alert-dialog.trigger&gt;</code> to build a card-style trigger with an icon and descriptive text.</p>
                </x-jds::alert-dialog.body>
                <x-jds::alert-dialog.footer>
                    <x-jds::button slot="close" variant="tertiary">Cancel</x-jds::button>
                    <x-jds::button slot="close" variant="danger">Delete Item</x-jds::button>
                </x-jds::alert-dialog.footer>
            </x-jds::alert-dialog.dialog>
        </x-jds::alert-dialog.container>
    </x-jds::alert-dialog.backdrop>
</x-jds::alert-dialog>

<style>
    @media (min-width: 40rem) {
        .demo-alert-width { max-width: 400px; }
    }
    .demo-alert-trigger {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px;
        border-radius: 16px;
        background-color: var(--jds-surface);
        box-shadow: 0 1px 2px rgb(0 0 0 / 5%);
        user-select: none;
    }
    @media (hover: hover) {
        .demo-alert-trigger:hover { background-color: var(--jds-surface-secondary); }
    }
    .demo-alert-trigger-icon {
        display: grid;
        place-items: center;
        flex: none;
        width: 48px;
        height: 48px;
        border-radius: 12px;
        color: var(--jds-danger-soft-foreground);
        background-color: var(--jds-danger-soft);
    }
    .demo-alert-trigger-copy { display: flex; flex-direction: column; gap: 2px; }
    .demo-alert-trigger-copy strong { font-size: 14px; font-weight: 600; line-height: 20px; }
    .demo-alert-trigger-copy > span { color: var(--jds-muted); font-size: 12px; line-height: 16px; }
</style>
