<x-jds::button id="edit-action-toggle" variant="secondary" aria-controls="edit-actions" aria-expanded="false">
    편집 작업 열기
</x-jds::button>

<x-jds::action-bar id="edit-actions" aria-label="편집 작업" orientation="vertical" focus-return="edit-action-toggle">
    <x-jds::action-bar.prefix><strong>메모 편집</strong></x-jds::action-bar.prefix>
    <x-jds::separator />
    <x-jds::action-bar.content>
        <x-jds::button id="save-note" size="sm">저장</x-jds::button>
        <x-jds::button data-action-bar-close size="sm" variant="tertiary">취소</x-jds::button>
    </x-jds::action-bar.content>
</x-jds::action-bar>
<p id="edit-result" role="status" style="position: absolute; inset-block-start: .75rem; margin: 0;"></p>

<script>
    const trigger = document.getElementById('edit-action-toggle');
    const bar = document.getElementById('edit-actions');

    trigger.addEventListener('click', () => {
        bar.isOpen = !bar.isOpen;
    });
    bar.addEventListener('jds:action-bar-open-change', () => {
        trigger.setAttribute('aria-expanded', String(bar.isOpen));
    });
    document.getElementById('save-note').addEventListener('click', () => {
        document.getElementById('edit-result').textContent = '메모가 저장되었습니다.';
        bar.isOpen = false;
    });
</script>
