<x-jds::alert-dialog>
    <x-jds::button variant="secondary">Sign out</x-jds::button>
    <x-jds::alert-dialog.backdrop variant="blur" class="demo-alert-styled-backdrop">
        <x-jds::alert-dialog.container>
            <x-jds::alert-dialog.dialog class="demo-alert-styled-panel">
                <div class="demo-alert-wash" aria-hidden="true"></div>
                <div class="demo-alert-line" aria-hidden="true"></div>
                <x-jds::alert-dialog.header>
                    <x-jds::alert-dialog.icon status="accent" />
                    <x-jds::alert-dialog.heading>Sign out of your account?</x-jds::alert-dialog.heading>
                </x-jds::alert-dialog.header>
                <x-jds::alert-dialog.body>
                    <p>Signing out on this device may discard unsaved work in <strong>Acme Workspace</strong>. Save your changes to the cloud before signing out.</p>
                </x-jds::alert-dialog.body>
                <x-jds::alert-dialog.footer>
                    <x-jds::button slot="close" variant="tertiary">Stay signed in</x-jds::button>
                    <x-jds::button slot="close">Sign out</x-jds::button>
                </x-jds::alert-dialog.footer>
            </x-jds::alert-dialog.dialog>
        </x-jds::alert-dialog.container>
    </x-jds::alert-dialog.backdrop>
</x-jds::alert-dialog>

<style>
    .demo-alert-styled-backdrop {
        --demo-alert-backdrop-opacity: 50%;
        background: color-mix(in oklab, var(--jds-overlay) var(--demo-alert-backdrop-opacity), transparent);
    }
    .demo-alert-styled-panel {
        --demo-alert-border-opacity: 80%;
        --demo-alert-ring-opacity: 10%;
        --demo-alert-wash-opacity: 6%;
        --demo-alert-line-opacity: 35%;
        border: 1px solid color-mix(in oklab, var(--jds-border) var(--demo-alert-border-opacity), transparent);
        background: var(--jds-surface);
        box-shadow: 0 0 0 1px color-mix(in oklab, var(--jds-accent) var(--demo-alert-ring-opacity), transparent),
            0 25px 50px -12px rgb(0 0 0 / 25%);
    }
    @media (min-width: 40rem) {
        .demo-alert-styled-panel { max-width: 400px; }
    }
    [data-jds-theme="dark"] .demo-alert-styled-backdrop { --demo-alert-backdrop-opacity: 60%; }
    [data-jds-theme="dark"] .demo-alert-styled-panel {
        --demo-alert-border-opacity: 90%;
        --demo-alert-ring-opacity: 15%;
        --demo-alert-wash-opacity: 10%;
        --demo-alert-line-opacity: 45%;
    }
    .demo-alert-wash, .demo-alert-line { position: absolute; top: 0; pointer-events: none; }
    .demo-alert-wash {
        inset-inline: 0;
        height: 96px;
        background: linear-gradient(to bottom,
            color-mix(in oklab, var(--jds-accent) var(--demo-alert-wash-opacity), transparent), transparent);
    }
    .demo-alert-line {
        inset-inline: 32px;
        height: 1px;
        background: linear-gradient(to right, transparent,
            color-mix(in oklab, var(--jds-accent) var(--demo-alert-line-opacity), transparent), transparent);
    }
    .demo-alert-styled-panel :is(.jds-alert-dialog__header, .jds-alert-dialog__body) { position: relative; }
    .demo-alert-styled-panel strong { color: var(--jds-foreground); }
</style>
