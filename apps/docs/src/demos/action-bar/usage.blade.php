<div style="width: min(100%, 480px); padding-bottom: 3rem;">
    <x-jds::card>
        <x-jds::card.header>
            <x-jds::card.title>배송 목록</x-jds::card.title>
            <x-jds::card.description>배송을 선택하면 일괄 작업을 실행할 수 있습니다.</x-jds::card.description>
        </x-jds::card.header>
        <x-jds::card.content>
            <form id="shipment-list" style="display: grid; gap: .75rem;">
                <x-jds::checkbox id="shipment-1042" name="shipments[]" value="1042">배송 #1042 · 서울</x-jds::checkbox>
                <x-jds::checkbox name="shipments[]" value="1043">배송 #1043 · 인천</x-jds::checkbox>
                <x-jds::checkbox name="shipments[]" value="1044">배송 #1044 · 부산</x-jds::checkbox>
            </form>
        </x-jds::card.content>
        <x-jds::card.footer>
            <span id="shipment-result" role="status" style="font-size: .875rem; color: var(--muted);"></span>
        </x-jds::card.footer>
    </x-jds::card>

    <x-jds::action-bar id="shipment-actions" aria-label="배송 일괄 작업" focus-return="shipment-1042">
        <x-jds::action-bar.prefix>
            <strong id="shipment-count" aria-live="polite">0건 선택</strong>
        </x-jds::action-bar.prefix>
        <x-jds::separator orientation="vertical" />
        <x-jds::action-bar.content>
            <x-jds::button id="flag-shipments" size="sm" variant="secondary">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path d="M3 14V3m0 0c3-3 7 3 10 0v7c-3 3-7-3-10 0" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <span class="jds-action-bar__label">검토 표시</span>
            </x-jds::button>
        </x-jds::action-bar.content>
        <x-jds::action-bar.suffix>
            <x-jds::action-bar.close-button aria-label="배송 선택 해제" />
        </x-jds::action-bar.suffix>
    </x-jds::action-bar>
</div>

<script>
    const list = document.getElementById('shipment-list');
    const bar = document.getElementById('shipment-actions');
    const count = document.getElementById('shipment-count');
    const result = document.getElementById('shipment-result');

    function updateBar() {
        const selected = new FormData(list).getAll('shipments[]');
        count.textContent = `${selected.length}건 선택`;
        bar.isOpen = selected.length > 0;
    }

    list.addEventListener('change', updateBar);
    bar.addEventListener('jds:action-bar-open-change', () => {
        if (!bar.isOpen) {
            list.reset();
            count.textContent = '0건 선택';
        }
    });
    document.getElementById('flag-shipments').addEventListener('click', () => {
        const selected = new FormData(list).getAll('shipments[]');
        result.textContent = `${selected.length}건에 검토 표시를 추가했습니다.`;
        bar.isOpen = false;
    });
</script>
