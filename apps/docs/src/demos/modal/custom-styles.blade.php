<style>
    .styled-modal-backdrop { background: color-mix(in oklab, var(--jds-overlay) 50%, transparent); }
    .styled-modal-dialog {
        position: relative;
        overflow: hidden;
        border: 1px solid color-mix(in oklab, var(--jds-border) 80%, transparent);
        background: color-mix(in oklab, var(--jds-surface) 90%, transparent);
        box-shadow: 0 24px 48px -12px rgb(0 0 0 / .25), 0 0 0 1px rgb(0 0 0 / .05);
        backdrop-filter: blur(24px);
    }
    .styled-modal-dialog::before,
    .styled-modal-dialog::after { position: absolute; top: 0; pointer-events: none; content: ""; }
    .styled-modal-dialog::before { inset-inline: 0; height: 5rem; background: linear-gradient(color-mix(in oklab, var(--jds-muted) 8%, transparent), transparent); }
    .styled-modal-dialog::after { inset-inline: 2.5rem; height: 1px; background: linear-gradient(90deg, transparent, color-mix(in oklab, var(--jds-muted) 40%, transparent), transparent); }
    .styled-modal-icon { background: var(--jds-default); color: var(--jds-foreground); }
    [data-jds-theme="dark"] .styled-modal-backdrop { background: color-mix(in oklab, var(--jds-overlay) 65%, transparent); }
    [data-jds-theme="dark"] .styled-modal-dialog {
        border-color: color-mix(in oklab, var(--jds-border) 90%, transparent);
        background: color-mix(in oklab, var(--jds-surface) 85%, transparent);
        box-shadow: 0 24px 48px -12px rgb(0 0 0 / .25), 0 0 0 1px rgb(255 255 255 / .1);
    }
    @media (min-width: 40rem) {
        .styled-modal-dialog { max-width: 340px; }
    }
</style>

<x-jds::modal>
    <x-jds::button variant="secondary">열기</x-jds::button>
    <x-jds::modal.backdrop variant="blur" class="styled-modal-backdrop">
        <x-jds::modal.container>
            <x-jds::modal.dialog class="styled-modal-dialog">
                <x-jds::modal.close-trigger />
                <x-jds::modal.header style="position: relative;">
                    <x-jds::modal.icon aria-hidden="true" class="styled-modal-icon">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="10" cy="10" r="7" />
                            <path d="m6.5 10 2.25 2.25 4.75-4.75" />
                        </svg>
                    </x-jds::modal.icon>
                    <x-jds::modal.heading>변경사항을 저장했습니다</x-jds::modal.heading>
                </x-jds::modal.header>
                <x-jds::modal.body style="position: relative;">
                    <p style="margin: 0; color: var(--jds-muted); font-size: .875rem;">다른 기기에서도 저장한 초안을 열 수 있습니다.</p>
                </x-jds::modal.body>
                <x-jds::modal.footer>
                    <x-jds::button slot="close" full-width>완료</x-jds::button>
                </x-jds::modal.footer>
            </x-jds::modal.dialog>
        </x-jds::modal.container>
    </x-jds::modal.backdrop>
</x-jds::modal>
