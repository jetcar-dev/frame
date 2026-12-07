@php
    $vehicles = [
        ['1', '12가 1042', '서울', '배차 대기'],
        ['2', '35나 2081', '인천', '배차 대기'],
        ['3', '48다 1127', '부산', '배차 완료'],
    ];
@endphp

<div style="width: 100%; padding-bottom: 4rem;">
    <x-jds::table>
        <x-jds::table.scroll-container>
            <x-jds::table.content id="dispatch-table" aria-label="차량 배차 목록" selection-mode="multiple" style="min-width: 420px;">
                <x-jds::table.header>
                    <x-jds::table.column><x-jds::checkbox slot="selection" aria-label="전체 차량 선택" /></x-jds::table.column>
                    <x-jds::table.column is-row-header>차량</x-jds::table.column>
                    <x-jds::table.column>지역</x-jds::table.column>
                    <x-jds::table.column>배차 상태</x-jds::table.column>
                </x-jds::table.header>
                <x-jds::table.body>
                    @foreach ($vehicles as [$id, $number, $area, $status])
                        <x-jds::table.row :row-key="$id">
                            <x-jds::table.cell><x-jds::checkbox slot="selection" :aria-label="$number.' 선택'" /></x-jds::table.cell>
                            <x-jds::table.cell>{{ $number }}</x-jds::table.cell>
                            <x-jds::table.cell>{{ $area }}</x-jds::table.cell>
                            <x-jds::table.cell :id="'dispatch-status-'.$id">{{ $status }}</x-jds::table.cell>
                        </x-jds::table.row>
                    @endforeach
                </x-jds::table.body>
            </x-jds::table.content>
        </x-jds::table.scroll-container>
    </x-jds::table>

    <x-jds::action-bar id="dispatch-actions" aria-label="배차 일괄 작업" focus-return="dispatch-table">
        <x-jds::action-bar.prefix><strong id="dispatch-count" aria-live="polite">0대 선택</strong></x-jds::action-bar.prefix>
        <x-jds::separator orientation="vertical" />
        <x-jds::action-bar.content>
            <x-jds::button id="complete-dispatch" size="sm">배차 완료</x-jds::button>
        </x-jds::action-bar.content>
        <x-jds::action-bar.suffix>
            <x-jds::action-bar.close-button aria-label="차량 선택 해제" />
        </x-jds::action-bar.suffix>
    </x-jds::action-bar>
</div>

<script>
    const table = document.getElementById('dispatch-table');
    const bar = document.getElementById('dispatch-actions');
    const count = document.getElementById('dispatch-count');

    function updateBar() {
        const selected = table.selectedKeys;
        count.textContent = `${selected.length}대 선택`;
        bar.isOpen = selected.length > 0;
    }

    table.addEventListener('jds:table-selection-change', updateBar);
    bar.addEventListener('jds:action-bar-open-change', () => {
        if (!bar.isOpen) {
            table.selectedKeys = [];
            count.textContent = '0대 선택';
        }
    });

    document.getElementById('complete-dispatch').addEventListener('click', () => {
        for (const key of table.selectedKeys) {
            document.getElementById(`dispatch-status-${key}`).textContent = '배차 완료';
        }
        bar.isOpen = false;
    });
</script>
