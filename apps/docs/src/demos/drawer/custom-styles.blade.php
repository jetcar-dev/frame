<x-jds::drawer>
    <x-jds::button variant="secondary">필터 열기</x-jds::button>
    <x-jds::drawer.backdrop variant="blur">
        <x-jds::drawer.content placement="right">
            <x-jds::drawer.dialog style="border-inline-start: 1px solid color-mix(in oklab, var(--jds-border) 80%, transparent); background: var(--jds-surface);">
                <x-jds::drawer.header>
                    <x-jds::drawer.heading style="color: var(--jds-foreground);">필터</x-jds::drawer.heading>
                </x-jds::drawer.header>
                <x-jds::drawer.body>
                    <p style="margin: 0; font-size: .875rem; color: var(--jds-muted);">상태, 담당자 또는 날짜로 검색 결과를 좁힐 수 있습니다.</p>
                </x-jds::drawer.body>
                <x-jds::drawer.footer>
                    <x-jds::button variant="secondary" slot="close">취소</x-jds::button>
                    <x-jds::button slot="close">적용</x-jds::button>
                </x-jds::drawer.footer>
            </x-jds::drawer.dialog>
        </x-jds::drawer.content>
    </x-jds::drawer.backdrop>
</x-jds::drawer>
