<div style="display:grid;gap:2rem;width:100%;max-width:42rem">
    <section aria-labelledby="close-slot-example" style="display:grid;gap:.5rem">
        <h3 id="close-slot-example" style="margin:0;font-size:1.125rem;line-height:1.75rem;font-weight:600;overflow-wrap:anywhere">slot="close" 사용</h3>
        <p style="margin:0;color:var(--jds-muted);font-size:.875rem;line-height:1.25rem">모달 안의 Button에 <code>slot="close"</code>를 지정하면 버튼을 눌렀을 때 자동으로 닫힙니다.</p>
        <x-jds::modal>
            <x-jds::button variant="secondary">모달 열기</x-jds::button>
            <x-jds::modal.backdrop>
                <x-jds::modal.container>
                    <x-jds::modal.dialog style="max-width:360px">
                        <x-jds::modal.header>
                            <x-jds::modal.icon style="background:var(--jds-accent-soft);color:var(--jds-accent-soft-foreground)">
                                <svg aria-hidden="true" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                                    <circle cx="10" cy="10" r="8" />
                                    <path d="M10 9v5m0-8v.25" />
                                </svg>
                            </x-jds::modal.icon>
                            <x-jds::modal.heading>slot="close" 사용</x-jds::modal.heading>
                        </x-jds::modal.header>
                        <x-jds::modal.body>
                            <p>아래 두 버튼에는 모두 <code>slot="close"</code>가 있어 어느 쪽을 눌러도 모달이 닫힙니다.</p>
                        </x-jds::modal.body>
                        <x-jds::modal.footer>
                            <x-jds::button variant="secondary" slot="close">취소</x-jds::button>
                            <x-jds::button slot="close">확인</x-jds::button>
                        </x-jds::modal.footer>
                    </x-jds::modal.dialog>
                </x-jds::modal.container>
            </x-jds::modal.backdrop>
        </x-jds::modal>
    </section>

    <section aria-labelledby="close-event-example" style="display:grid;gap:.5rem">
        <h3 id="close-event-example" style="margin:0;font-size:1.125rem;line-height:1.75rem;font-weight:600;overflow-wrap:anywhere">코드에서 닫기</h3>
        <p style="margin:0;color:var(--jds-muted);font-size:.875rem;line-height:1.25rem">검증이나 저장을 마친 뒤 <code>isOpen</code>에 <code>false</code>를 대입합니다.</p>
        <x-jds::modal>
            <x-jds::button variant="secondary">모달 열기</x-jds::button>
            <x-jds::modal.backdrop>
                <x-jds::modal.container>
                    <x-jds::modal.dialog id="custom-close-demo" style="max-width:360px">
                        <x-jds::modal.header>
                            <x-jds::modal.icon style="background:var(--jds-success-soft);color:var(--jds-success-soft-foreground)">
                                <svg aria-hidden="true" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="10" cy="10" r="8" />
                                    <path d="m6.5 10 2.25 2.25L13.5 7.5" />
                                </svg>
                            </x-jds::modal.icon>
                            <x-jds::modal.heading>코드에서 닫기</x-jds::modal.heading>
                        </x-jds::modal.header>
                        <x-jds::modal.body>
                            <p>아래 버튼은 <code>slot="close"</code> 없이 이벤트로 닫습니다. 이벤트를 보내기 전에 필요한 검증을 추가할 수 있습니다.</p>
                        </x-jds::modal.body>
                        <x-jds::modal.footer>
                            <x-jds::button variant="secondary" data-demo-close>취소</x-jds::button>
                            <x-jds::button data-demo-close>확인</x-jds::button>
                        </x-jds::modal.footer>
                    </x-jds::modal.dialog>
                </x-jds::modal.container>
            </x-jds::modal.backdrop>
        </x-jds::modal>
    </section>
</div>

<script>
    const dialog = document.getElementById('custom-close-demo');
    dialog.addEventListener('click', (event) => {
        if (!event.target.closest('[data-demo-close]')) return;

        dialog.closest('[data-jds-overlay]').isOpen = false;
    });
</script>
