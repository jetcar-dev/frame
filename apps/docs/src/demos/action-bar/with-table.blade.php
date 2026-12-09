@php
    $vehicles = [
        ['1', '12가 1042', '김민준', '서울', '배차 대기', '2026-11-02'],
        ['2', '35나 2081', '이서연', '인천', '배차 대기', '2026-11-04'],
        ['3', '48다 1127', '박지훈', '부산', '배차 완료', '2026-11-07'],
        ['4', '16라 5720', '최유진', '대전', '배차 완료', '2026-11-09'],
        ['5', '29마 8043', '정도윤', '광주', '배차 대기', '2026-11-12'],
        ['6', '63바 3915', '한수빈', '수원', '배차 완료', '2026-11-14'],
        ['7', '82사 1568', '오하준', '울산', '배차 완료', '2026-11-18'],
        ['8', '94아 7206', '윤지아', '창원', '점검 중', '2026-11-21'],
    ];
@endphp

<style>
    .dispatch-demo { width: 100%; align-self: start; padding: 1.25rem; }
    .dispatch-demo__vehicle { display: flex; align-items: center; gap: .75rem; }
    .dispatch-demo__vehicle-text { display: grid; }
    .dispatch-demo__driver { font-size: .75rem; color: var(--jds-muted); }
    .dispatch-demo__result { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); white-space: nowrap; }
</style>

<div class="dispatch-demo">
    <x-jds::table>
        <x-jds::table.scroll-container>
            <x-jds::table.content id="dispatch-table" aria-label="차량 배차 목록" selection-mode="multiple" style="min-width: 640px;">
                <x-jds::table.header>
                    <x-jds::table.column><x-jds::checkbox slot="selection" aria-label="전체 차량 선택" /></x-jds::table.column>
                    <x-jds::table.column is-row-header>차량</x-jds::table.column>
                    <x-jds::table.column>지역</x-jds::table.column>
                    <x-jds::table.column>배차 상태</x-jds::table.column>
                    <x-jds::table.column>등록일</x-jds::table.column>
                </x-jds::table.header>
                <x-jds::table.body>
                    @foreach ($vehicles as [$id, $number, $driver, $area, $status, $date])
                        <x-jds::table.row :row-key="$id">
                            <x-jds::table.cell><x-jds::checkbox slot="selection" :aria-label="$number.' 선택'" /></x-jds::table.cell>
                            <x-jds::table.cell>
                                <div class="dispatch-demo__vehicle">
                                    <x-jds::avatar size="sm">
                                        <x-jds::avatar.fallback>{{ mb_substr($driver, 0, 1) }}</x-jds::avatar.fallback>
                                    </x-jds::avatar>
                                    <span class="dispatch-demo__vehicle-text">
                                        <span>{{ $number }}</span>
                                        <span class="dispatch-demo__driver">{{ $driver }}</span>
                                    </span>
                                </div>
                            </x-jds::table.cell>
                            <x-jds::table.cell>{{ $area }}</x-jds::table.cell>
                            <x-jds::table.cell>
                                <x-jds::chip size="sm" variant="soft" :color="$status === '배차 완료' ? 'success' : 'warning'">
                                    <x-jds::chip.label :id="'dispatch-status-'.$id">{{ $status }}</x-jds::chip.label>
                                </x-jds::chip>
                            </x-jds::table.cell>
                            <x-jds::table.cell><time datetime="{{ $date }}">{{ $date }}</time></x-jds::table.cell>
                        </x-jds::table.row>
                    @endforeach
                </x-jds::table.body>
            </x-jds::table.content>
        </x-jds::table.scroll-container>
    </x-jds::table>
    <p id="dispatch-result" role="status" class="dispatch-demo__result"></p>
</div>

<x-jds::action-bar id="dispatch-actions" for="dispatch-table" aria-label="배차 일괄 작업" focus-return="dispatch-table">
    <x-jds::action-bar.prefix>
        <x-jds::chip size="sm" aria-live="polite">
            <x-jds::chip.label><x-jds::action-bar.selection-count id="dispatch-count" /></x-jds::chip.label>
        </x-jds::chip>
    </x-jds::action-bar.prefix>
    <x-jds::separator orientation="vertical" />
    <x-jds::action-bar.content>
        <x-jds::button id="edit-dispatch" size="sm" variant="ghost">
            <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
                <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" d="M14.3601 4.07866L15.2869 3.15178C16.8226 1.61607 19.3125 1.61607 20.8482 3.15178C22.3839 4.68748 22.3839 7.17735 20.8482 8.71306L19.9213 9.63993M14.3601 4.07866C14.3601 4.07866 14.4759 6.04828 16.2138 7.78618C17.9517 9.52407 19.9213 9.63993 19.9213 9.63993M19.9213 9.63993L11.4001 18.1612C10.8229 18.7383 10.5344 19.0269 10.2162 19.2751C9.84082 19.5679 9.43469 19.8189 9.00498 20.0237C8.6407 20.1973 8.25352 20.3263 7.47918 20.5844L4.19792 21.6782L3.39584 21.9456C3.01478 22.0726 2.59466 21.9734 2.31063 21.6894C2.0266 21.4053 1.92743 20.9852 2.05445 20.6042L2.32181 19.8021L3.41556 16.5208C3.67368 15.7465 3.80273 15.3593 3.97634 14.995C4.18114 14.5653 4.43213 14.1592 4.7249 13.7838C4.97308 13.4656 5.26166 13.1771 5.83882 12.5999L14.3601 4.07866M4.19792 21.6782L2.32181 19.8021"/>
            </svg>
            <span class="jds-action-bar__label">편집</span>
        </x-jds::button>
        <x-jds::button id="export-dispatch" size="sm" variant="ghost">
            <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
                <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"><path d="M3 15C3 17.8284 3 19.2426 3.87868 20.1213C4.75736 21 6.17157 21 9 21H15C17.8284 21 19.2426 21 20.1213 20.1213C21 19.2426 21 17.8284 21 15"/><path d="M12 3V16M8 11.625L12 16L16 11.625"/></g>
            </svg>
            <span class="jds-action-bar__label">내보내기</span>
        </x-jds::button>
        <x-jds::button id="archive-dispatch" size="sm" variant="ghost">
            <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
                <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"><path d="M10.5 13.5H13.5C13.9659 13.5 14.1989 13.5 14.3827 13.4239C14.6277 13.3224 14.8224 13.1277 14.9239 12.8827C15 12.6989 15 12.4659 15 12C15 11.5341 15 11.3011 14.9239 11.1173C14.8224 10.8723 14.6277 10.6776 14.3827 10.5761C14.1989 10.5 13.9659 10.5 13.5 10.5H10.5C10.0341 10.5 9.80109 10.5 9.61732 10.5761C9.37229 10.6776 9.17761 10.8723 9.07612 11.1173C9 11.3011 9 11.5341 9 12C9 12.4659 9 12.6989 9.07612 12.8827C9.17761 13.1277 9.37229 13.3224 9.61732 13.4239C9.80109 13.5 10.0341 13.5 10.5 13.5Z"/><path d="M20.5 7V13C20.5 16.7712 20.5 18.6569 19.3284 19.8284C18.1569 21 16.2712 21 12.5 21H11.5C7.72876 21 5.84315 21 4.67157 19.8284C3.5 18.6569 3.5 16.7712 3.5 13V7"/><path d="M4 7H20C20.9428 7 21.4142 7 21.7071 6.70711C22 6.41421 22 5.94281 22 5C22 4.05719 22 3.58579 21.7071 3.29289C21.4142 3 20.9428 3 20 3H4C3.05719 3 2.58579 3 2.29289 3.29289C2 3.58579 2 4.05719 2 5C2 5.94281 2 6.41421 2.29289 6.70711C2.58579 7 3.05719 7 4 7Z"/></g>
            </svg>
            <span class="jds-action-bar__label">보관</span>
        </x-jds::button>
        <x-jds::button id="delete-dispatch" size="sm" variant="danger-soft">
            <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
                <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5"><path d="M20.5001 6H3.5"/><path d="M18.8332 8.5L18.3732 15.3991C18.1962 18.054 18.1077 19.3815 17.2427 20.1907C16.3777 21 15.0473 21 12.3865 21H11.6132C8.95235 21 7.62195 21 6.75694 20.1907C5.89194 19.3815 5.80344 18.054 5.62644 15.3991L5.1665 8.5"/><path d="M9.5 11L10 16"/><path d="M14.5 11L14 16"/><path d="M6.5 6C6.55588 6 6.58382 6 6.60915 5.99936C7.43259 5.97849 8.15902 5.45491 8.43922 4.68032C8.44784 4.65649 8.45667 4.62999 8.47434 4.57697L8.57143 4.28571L8.57143 4.2857C8.65431 4.03708 8.69575 3.91275 8.75071 3.8072C8.97001 3.38607 9.37574 3.09364 9.84461 3.01877C9.96213 3 10.0932 3 10.3553 3H13.6447C13.9068 3 14.0379 3 14.1554 3.01877C14.6243 3.09364 15.03 3.38607 15.2493 3.8072C15.3043 3.91276 15.3457 4.03708 15.4286 4.28571L15.5257 4.57697L15.5258 4.57733C15.5433 4.63004 15.5522 4.65656 15.5608 4.68032C15.841 5.45491 16.5674 5.97849 17.3909 5.99936C17.4162 6 17.4441 6 17.5 6"/></g>
            </svg>
            <span class="jds-action-bar__label">삭제</span>
        </x-jds::button>
    </x-jds::action-bar.content>
    <x-jds::separator orientation="vertical" />
    <x-jds::action-bar.suffix>
        <x-jds::action-bar.close-button aria-label="선택 해제" />
    </x-jds::action-bar.suffix>
</x-jds::action-bar>

<script>
    const table = document.getElementById('dispatch-table');
    const bar = document.getElementById('dispatch-actions');
    const result = document.getElementById('dispatch-result');

    function updateStatus(status) {
        const keys = bar.selectedKeys;
        for (const key of keys) {
            const label = document.getElementById('dispatch-status-' + key);
            label.textContent = status;
            const chip = label.closest('[data-slot="chip"]');
            chip.classList.remove('jds-chip--success', 'jds-chip--warning');
            chip.classList.add('jds-chip--default');
        }
        result.textContent = keys.length + '대의 상태를 변경했습니다.';
        bar.isOpen = false;
    }

    document.getElementById('edit-dispatch').addEventListener('click', () => updateStatus('검토 중'));
    document.getElementById('archive-dispatch').addEventListener('click', () => updateStatus('보관'));
    document.getElementById('export-dispatch').addEventListener('click', () => {
        const keys = bar.selectedKeys;
        const rows = keys.map(key => {
            const row = Array.from(table.querySelectorAll('[data-row-key]')).find(row => row.dataset.rowKey === key);
            return row.innerText;
        });
        const url = URL.createObjectURL(new Blob([rows.join('\n')], {type: 'text/plain;charset=utf-8'}));
        const link = document.createElement('a');
        link.href = url;
        link.download = 'dispatch.txt';
        link.click();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
        result.textContent = keys.length + '대를 내보냈습니다.';
        bar.isOpen = false;
    });
    document.getElementById('delete-dispatch').addEventListener('click', () => {
        const keys = bar.selectedKeys;
        bar.isOpen = false;
        for (const key of keys) {
            const row = Array.from(table.querySelectorAll('[data-row-key]')).find(row => row.dataset.rowKey === key);
            row?.remove();
        }
        result.textContent = keys.length + '대를 삭제했습니다.';
    });
</script>
