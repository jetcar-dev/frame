<div style="display:grid;gap:1.5rem;width:100%;max-width:24rem">
    <section aria-labelledby="backdrop-example" style="display:grid;gap:.5rem">
        <h3 id="backdrop-example" style="margin:0;font-size:1.125rem;line-height:1.75rem;font-weight:600;overflow-wrap:anywhere">is-dismissable</h3>
        <p style="margin:0;color:var(--jds-muted);font-size:.875rem;line-height:1.25rem">배경을 클릭해 닫을 수 있는지 설정합니다. 기본값은 <code>true</code>입니다.</p>
        <x-jds::modal>
            <x-jds::button variant="secondary">모달 열기</x-jds::button>
            <x-jds::modal.backdrop :is-dismissable="false">
                <x-jds::modal.container>
                    <x-jds::modal.dialog style="max-width:360px">
                        <x-jds::modal.close-trigger />
                        <x-jds::modal.header>
                            <x-jds::modal.icon style="background:var(--jds-default);color:var(--jds-foreground)">
                                <svg aria-hidden="true" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                                    <circle cx="10" cy="10" r="8" />
                                    <path d="M10 9v5m0-8v.25" />
                                </svg>
                            </x-jds::modal.icon>
                            <x-jds::modal.heading>is-dismissable = false</x-jds::modal.heading>
                            <p style="margin:0;color:var(--jds-muted);font-size:.875rem;line-height:1.25rem">배경을 클릭해도 닫히지 않습니다.</p>
                        </x-jds::modal.header>
                        <x-jds::modal.body>
                            <p>모달 바깥을 클릭해 보세요. 닫으려면 위쪽 ×나 아래쪽 닫기 버튼을 누르거나 Escape 키를 사용하세요.</p>
                        </x-jds::modal.body>
                        <x-jds::modal.footer>
                            <x-jds::button slot="close" style="width:100%">닫기</x-jds::button>
                        </x-jds::modal.footer>
                    </x-jds::modal.dialog>
                </x-jds::modal.container>
            </x-jds::modal.backdrop>
        </x-jds::modal>
    </section>

    <section aria-labelledby="keyboard-example" style="display:grid;gap:.5rem">
        <h3 id="keyboard-example" style="margin:0;font-size:1.125rem;line-height:1.75rem;font-weight:600;overflow-wrap:anywhere">is-keyboard-dismiss-disabled</h3>
        <p style="margin:0;color:var(--jds-muted);font-size:.875rem;line-height:1.25rem">설정하면 Escape 키로 닫을 수 없습니다. 배경 클릭 설정과는 별개입니다.</p>
        <x-jds::modal>
            <x-jds::button variant="secondary">모달 열기</x-jds::button>
            <x-jds::modal.backdrop is-keyboard-dismiss-disabled>
                <x-jds::modal.container>
                    <x-jds::modal.dialog style="max-width:360px">
                        <x-jds::modal.close-trigger />
                        <x-jds::modal.header>
                            <x-jds::modal.icon style="background:var(--jds-default);color:var(--jds-foreground)">
                                <svg aria-hidden="true" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                                    <circle cx="10" cy="10" r="8" />
                                    <path d="M10 9v5m0-8v.25" />
                                </svg>
                            </x-jds::modal.icon>
                            <x-jds::modal.heading>is-keyboard-dismiss-disabled = true</x-jds::modal.heading>
                            <p style="margin:0;color:var(--jds-muted);font-size:.875rem;line-height:1.25rem">Escape 키로 닫을 수 없습니다.</p>
                        </x-jds::modal.header>
                        <x-jds::modal.body>
                            <p>Escape 키를 눌러 보세요. 닫으려면 위쪽 ×나 아래쪽 닫기 버튼을 누르거나 배경을 클릭하세요.</p>
                        </x-jds::modal.body>
                        <x-jds::modal.footer>
                            <x-jds::button slot="close" style="width:100%">닫기</x-jds::button>
                        </x-jds::modal.footer>
                    </x-jds::modal.dialog>
                </x-jds::modal.container>
            </x-jds::modal.backdrop>
        </x-jds::modal>
    </section>
</div>
