<style>
    .settings-modal-trigger {
        display: flex;
        align-items: center;
        gap: .75rem;
        padding: 1rem;
        border-radius: calc(var(--jds-radius) * 2);
        background: var(--jds-surface);
        color: var(--jds-foreground);
        box-shadow: 0 1px 2px rgb(0 0 0 / .06);
        text-align: start;
        cursor: pointer;
    }
    @media (hover: hover) {
        .settings-modal-trigger:hover { background: var(--jds-surface-secondary); }
    }
    .settings-modal-trigger-icon {
        display: grid;
        place-items: center;
        width: 3rem;
        height: 3rem;
        border-radius: calc(var(--jds-radius) * 1.5);
    }
    .settings-modal-trigger-icon,
    .settings-modal-icon { background: var(--jds-accent-soft); color: var(--jds-accent-soft-foreground); }
    .settings-modal-trigger-text { display: grid; gap: .125rem; }
    @media (min-width: 40rem) {
        .settings-modal-dialog { max-width: 360px; }
    }
</style>

<x-jds::modal.trigger for="custom-trigger-modal" class="settings-modal-trigger">
    <span class="settings-modal-trigger-icon">
        <svg aria-hidden="true" width="24" height="24" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="m8.5 2-.8 2.4-1.5.9-2.5-.5-1.5 2.6 1.7 1.8v1.6l-1.7 1.8 1.5 2.6 2.5-.5 1.5.9.8 2.4h3l.8-2.4 1.5-.9 2.5.5 1.5-2.6-1.7-1.8V9.2l1.7-1.8-1.5-2.6-2.5.5-1.5-.9-.8-2.4Z" />
            <circle cx="10" cy="10" r="2.5" />
        </svg>
    </span>
    <span class="settings-modal-trigger-text">
        <strong style="font-size: .875rem;">설정</strong>
        <span style="font-size: .75rem; color: var(--jds-muted);">환경설정 관리</span>
    </span>
</x-jds::modal.trigger>

<x-jds::modal id="custom-trigger-modal">
    <x-jds::modal.backdrop>
        <x-jds::modal.container>
            <x-jds::modal.dialog class="settings-modal-dialog">
                <x-jds::modal.close-trigger />
                <x-jds::modal.header>
                    <x-jds::modal.icon aria-hidden="true" class="settings-modal-icon">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m8.5 2-.8 2.4-1.5.9-2.5-.5-1.5 2.6 1.7 1.8v1.6l-1.7 1.8 1.5 2.6 2.5-.5 1.5.9.8 2.4h3l.8-2.4 1.5-.9 2.5.5 1.5-2.6-1.7-1.8V9.2l1.7-1.8-1.5-2.6-2.5.5-1.5-.9-.8-2.4Z" />
                            <circle cx="10" cy="10" r="2.5" />
                        </svg>
                    </x-jds::modal.icon>
                    <x-jds::modal.heading>설정</x-jds::modal.heading>
                </x-jds::modal.header>
                <x-jds::modal.body>
                    <p>카드 형태의 트리거에 아이콘과 설명을 함께 배치할 수 있습니다.</p>
                </x-jds::modal.body>
                <x-jds::modal.footer>
                    <x-jds::button variant="secondary" slot="close">취소</x-jds::button>
                    <x-jds::button slot="close">저장</x-jds::button>
                </x-jds::modal.footer>
            </x-jds::modal.dialog>
        </x-jds::modal.container>
    </x-jds::modal.backdrop>
</x-jds::modal>
