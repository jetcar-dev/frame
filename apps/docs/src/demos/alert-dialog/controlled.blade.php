@php
    $examples = [
        ['value', 'accent', 'With a state variable', 'Store the open state in a boolean and update it in response to button clicks.'],
        ['toggle', 'success', 'With a toggle button', 'Read the current value to toggle the dialog.'],
    ];
@endphp

<div class="demo-alert-controlled">
    @foreach ($examples as [$mode, $status, $heading, $description])
        <section>
            <h3>{{ $heading }}</h3>
            <p>{{ $description }}</p>

            <div class="demo-alert-controls">
                <p>Status: <code id="alert-{{ $mode }}-status">closed</code></p>
                <div style="display:flex; gap:8px">
                    <x-jds::button size="sm" variant="secondary" id="alert-{{ $mode }}-open">Open Dialog</x-jds::button>
                    <x-jds::button size="sm" variant="tertiary" id="alert-{{ $mode }}-toggle">Toggle</x-jds::button>
                </div>
            </div>

            <x-jds::alert-dialog id="alert-{{ $mode }}" :is-open="false">
                <x-jds::alert-dialog.backdrop>
                    <x-jds::alert-dialog.container>
                        <x-jds::alert-dialog.dialog class="demo-alert-width">
                            <x-jds::alert-dialog.close-trigger />
                            <x-jds::alert-dialog.header>
                                <x-jds::alert-dialog.icon :status="$status" />
                                <x-jds::alert-dialog.heading>{{ $heading }}</x-jds::alert-dialog.heading>
                            </x-jds::alert-dialog.header>
                            <x-jds::alert-dialog.body>
                                <p>Set <code>isOpen</code> to <code>true</code> to open and <code>false</code> to close.</p>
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
    @endforeach
</div>

<style>
    @media (min-width: 40rem) {
        .demo-alert-width { max-width: 400px; }
    }
    .demo-alert-controlled { display: grid; gap: 32px; width: min(100%, 28rem); }
    .demo-alert-controlled > section { display: grid; gap: 12px; }
    .demo-alert-controlled h3 { margin: 0; font-size: 18px; font-weight: 600; line-height: 28px; }
    .demo-alert-controlled > section > p { margin: 0; color: var(--jds-muted); font-size: 14px; line-height: 1.625; }
    .demo-alert-controls {
        display: grid;
        gap: 12px;
        padding: 16px;
        border-radius: 16px;
        background: var(--jds-surface);
        box-shadow: 0 1px 3px rgb(0 0 0 / 10%), 0 1px 2px -1px rgb(0 0 0 / 10%);
    }
    .demo-alert-controls p { margin: 0; color: var(--jds-muted); font-size: 12px; line-height: 16px; }
    .demo-alert-controls code { color: var(--jds-foreground); font-weight: 500; }
</style>

<script>
    for (const id of ['alert-value', 'alert-toggle']) {
        const dialog = document.getElementById(id);
        const status = document.getElementById(id + '-status');
        const openButton = document.getElementById(id + '-open');
        const toggleButton = document.getElementById(id + '-toggle');

        function setOpen(open) {
            dialog.isOpen = open;
            status.textContent = open ? 'open' : 'closed';
        }

        openButton.addEventListener('click', () => setOpen(true));
        toggleButton.addEventListener('click', () => setOpen(!dialog.isOpen));
        dialog.addEventListener('openchange', event => setOpen(event.detail));
    }
</script>
