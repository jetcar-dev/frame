{{-- Circle Info icon from Gravity UI Icons 2.23.1. See NOTICE. --}}
<div class="demo-alert-sections" style="--demo-alert-gap:24px; --demo-alert-width:24rem">
    <section>
        <h3>is-dismissable</h3>
        <p>This option controls whether clicking the backdrop closes the dialog. Set <code>is-dismissable</code> to <code>true</code> to allow it.</p>
        <x-jds::alert-dialog>
            <x-jds::button variant="secondary">Open Alert Dialog</x-jds::button>
            <x-jds::alert-dialog.backdrop :is-dismissable="false">
                <x-jds::alert-dialog.container>
                    <x-jds::alert-dialog.dialog class="demo-alert-width">
                        <x-jds::alert-dialog.close-trigger />
                        <x-jds::alert-dialog.header>
                            <x-jds::alert-dialog.icon status="danger">
                                <svg viewBox="0 0 16 16" width="20" height="20" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" d="M8 13.5a5.5 5.5 0 1 0 0-11 5.5 5.5 0 0 0 0 11M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14m1-9.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0m-.25 3a.75.75 0 0 0-1.5 0V11a.75.75 0 0 0 1.5 0z" /></svg>
                            </x-jds::alert-dialog.icon>
                            <x-jds::alert-dialog.heading>is-dismissable = false</x-jds::alert-dialog.heading>
                            <p style="margin:0; color:var(--jds-muted); font-size:14px">Clicking the backdrop leaves the dialog open.</p>
                        </x-jds::alert-dialog.header>
                        <x-jds::alert-dialog.body>
                            <p>Click outside the panel. To dismiss it, choose Cancel or Confirm, or use the close button.</p>
                        </x-jds::alert-dialog.body>
                        <x-jds::alert-dialog.footer>
                            <x-jds::button slot="close" variant="tertiary">Cancel</x-jds::button>
                            <x-jds::button slot="close">Confirm</x-jds::button>
                        </x-jds::alert-dialog.footer>
                    </x-jds::alert-dialog.dialog>
                </x-jds::alert-dialog.container>
            </x-jds::alert-dialog.backdrop>
        </x-jds::alert-dialog>
    </section>

    <section>
        <h3>is-keyboard-dismiss-disabled</h3>
        <p>This option controls whether pressing Escape closes the dialog. Set <code>is-keyboard-dismiss-disabled</code> to <code>false</code> to allow the shortcut.</p>
        <x-jds::alert-dialog>
            <x-jds::button variant="secondary">Open Alert Dialog</x-jds::button>
            <x-jds::alert-dialog.backdrop is-keyboard-dismiss-disabled>
                <x-jds::alert-dialog.container>
                    <x-jds::alert-dialog.dialog class="demo-alert-width">
                        <x-jds::alert-dialog.close-trigger />
                        <x-jds::alert-dialog.header>
                            <x-jds::alert-dialog.icon status="accent">
                                <svg viewBox="0 0 16 16" width="20" height="20" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" d="M8 13.5a5.5 5.5 0 1 0 0-11 5.5 5.5 0 0 0 0 11M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14m1-9.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0m-.25 3a.75.75 0 0 0-1.5 0V11a.75.75 0 0 0 1.5 0z" /></svg>
                            </x-jds::alert-dialog.icon>
                            <x-jds::alert-dialog.heading>is-keyboard-dismiss-disabled = true</x-jds::alert-dialog.heading>
                            <p style="margin:0; color:var(--jds-muted); font-size:14px">Escape is disabled.</p>
                        </x-jds::alert-dialog.header>
                        <x-jds::alert-dialog.body>
                            <p>Press Escape. The dialog stays open until you use one of its buttons.</p>
                        </x-jds::alert-dialog.body>
                        <x-jds::alert-dialog.footer>
                            <x-jds::button slot="close" variant="tertiary">Cancel</x-jds::button>
                            <x-jds::button slot="close">Confirm</x-jds::button>
                        </x-jds::alert-dialog.footer>
                    </x-jds::alert-dialog.dialog>
                </x-jds::alert-dialog.container>
            </x-jds::alert-dialog.backdrop>
        </x-jds::alert-dialog>
    </section>
</div>

<style>
    @media (min-width: 40rem) {
        .demo-alert-width { max-width: 400px; }
    }
    .demo-alert-sections {
        display: grid;
        gap: var(--demo-alert-gap);
        width: min(100%, var(--demo-alert-width));
    }
    .demo-alert-sections > section { display: grid; gap: 8px; }
    .demo-alert-sections h3 { margin: 0; font-size: 18px; font-weight: 600; line-height: 28px; }
    .demo-alert-sections > section > p { margin: 0; color: var(--jds-muted); font-size: 14px; line-height: 20px; }
</style>
