<div class="demo-alert-sections" style="--demo-alert-gap:32px; --demo-alert-width:42rem">
    <section>
        <h3>Using slot="close"</h3>
        <p>Add <code>slot="close"</code> to a button inside the dialog to close it when the button is activated.</p>
        <x-jds::alert-dialog>
            <x-jds::button variant="secondary">Open Dialog</x-jds::button>
            <x-jds::alert-dialog.backdrop>
                <x-jds::alert-dialog.container>
                    <x-jds::alert-dialog.dialog class="demo-alert-width">
                        <x-jds::alert-dialog.header>
                            <x-jds::alert-dialog.icon status="accent" />
                            <x-jds::alert-dialog.heading>Using slot="close"</x-jds::alert-dialog.heading>
                        </x-jds::alert-dialog.header>
                        <x-jds::alert-dialog.body>
                            <p>Both buttons use <code>slot="close"</code>. Either one dismisses the dialog.</p>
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
        <h3>Closing with JavaScript</h3>
        <p>Set <code>isOpen</code> to <code>false</code> after custom logic such as validation.</p>
        <x-jds::alert-dialog id="alert-dialog-close-methods">
            <x-jds::button variant="secondary">Open Dialog</x-jds::button>
            <x-jds::alert-dialog.backdrop>
                <x-jds::alert-dialog.container>
                    <x-jds::alert-dialog.dialog class="demo-alert-width">
                        <x-jds::alert-dialog.header>
                            <x-jds::alert-dialog.icon status="success" />
                            <x-jds::alert-dialog.heading>Closing with JavaScript</x-jds::alert-dialog.heading>
                        </x-jds::alert-dialog.header>
                        <x-jds::alert-dialog.body>
                            <p>Both buttons close the dialog by setting <code>isOpen</code> to <code>false</code>.</p>
                        </x-jds::alert-dialog.body>
                        <x-jds::alert-dialog.footer>
                            <x-jds::button data-demo-close variant="tertiary">Cancel</x-jds::button>
                            <x-jds::button data-demo-close>Confirm</x-jds::button>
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

<script>
    {
        const dialog = document.getElementById('alert-dialog-close-methods');

        for (const button of dialog.querySelectorAll('[data-demo-close]')) {
            button.addEventListener('click', () => {
                dialog.isOpen = false;
            });
        }
    }
</script>
