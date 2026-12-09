<style>
    .gradient-modal-backdrop {
        --gradient-base: black;
        background: linear-gradient(to top, color-mix(in oklab, var(--gradient-base) 80%, transparent), color-mix(in oklab, var(--gradient-base) 40%, transparent), transparent);
    }
    [data-jds-theme="dark"] .gradient-modal-backdrop { --gradient-base: var(--jds-surface-tertiary); }
    @media (min-width: 40rem) {
        .gradient-modal-dialog { max-width: 360px; }
    }
</style>

<x-jds::modal>
    <x-jds::button variant="secondary">사용자 정의 배경</x-jds::button>
    <x-jds::modal.backdrop variant="blur" class="gradient-modal-backdrop">
        <x-jds::modal.container>
            <x-jds::modal.dialog class="gradient-modal-dialog">
                <x-jds::modal.header style="align-items: center; text-align: center;">
                    <x-jds::modal.icon aria-hidden="true" style="background: var(--jds-accent-soft); color: var(--jds-accent-soft-foreground);">
                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round">
                            <path d="M10 2l1.8 5.8L18 10l-6.2 2.2L10 18l-1.8-5.8L2 10l6.2-2.2L10 2Z" />
                        </svg>
                    </x-jds::modal.icon>
                    <x-jds::modal.heading>그라디언트 배경</x-jds::modal.heading>
                </x-jds::modal.header>
                <x-jds::modal.body>
                    <p>아래쪽의 어두운 색에서 위쪽의 투명한 색으로 이어지는 배경에 흐림 효과를 적용합니다. 라이트·다크 모드에 맞춰 그라디언트 색상이 바뀝니다.</p>
                </x-jds::modal.body>
                <x-jds::modal.footer style="flex-direction: column-reverse;">
                    <x-jds::button slot="close" full-width>좋아요</x-jds::button>
                    <x-jds::button slot="close" variant="secondary" full-width>닫기</x-jds::button>
                </x-jds::modal.footer>
                <x-jds::modal.close-trigger />
            </x-jds::modal.dialog>
        </x-jds::modal.container>
    </x-jds::modal.backdrop>
</x-jds::modal>
