<div style="display: grid; justify-items: center; gap: 1rem; width: min(100%, 17.5rem);">
    <x-jds::file-tree id="file-selection" aria-label="선택할 파일" selection-mode="multiple" style="width: 100%;">
        <x-jds::file-tree.item item-key="src" title="src" expanded>
            <x-jds::file-tree.item item-key="components" title="components" expanded>
                <x-jds::file-tree.item item-key="button" title="button.tsx" />
                <x-jds::file-tree.item item-key="card" title="card.tsx" />
                <x-jds::file-tree.item item-key="modal" title="modal.tsx" />
            </x-jds::file-tree.item>
            <x-jds::file-tree.item item-key="utils" title="utils">
                <x-jds::file-tree.item item-key="helpers" title="helpers.ts" />
            </x-jds::file-tree.item>
        </x-jds::file-tree.item>
        <x-jds::file-tree.item item-key="readme" title="README.md" />
    </x-jds::file-tree>
    <output id="file-selection-status" style="color: var(--jds-muted); font-size: .875rem;" aria-live="polite">선택: 없음</output>
</div>
<script>
    (() => {
        const tree = document.getElementById('file-selection');
        const status = document.getElementById('file-selection-status');
        tree.addEventListener('change', () => {
            status.textContent = '선택: ' + (tree.selectedKeys.join(', ') || '없음');
        });
    })();
</script>
