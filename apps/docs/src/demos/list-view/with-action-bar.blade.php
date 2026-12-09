@php
    $files = [
        ['design', 'Design System', 'Updated 2 days ago', true],
        ['photos', 'Photos', 'Updated 1 week ago', true],
        ['readme', 'README.md', 'Updated 3 hours ago', false],
        ['package', 'package.json', 'Updated Yesterday', false],
        ['src', 'src', 'Updated Just now', true],
        ['public', 'public', 'Updated 5 days ago', true],
        ['config', 'tsconfig.json', 'Updated 1 week ago', false],
        ['license', 'LICENSE', 'Updated 1 month ago', false],
    ];
@endphp

<div style="width: min(100%, 28rem);">
    <x-jds::list-view id="file-list" aria-label="일괄 작업할 파일" selection-mode="multiple">
        @foreach ($files as [$key, $title, $description, $folder])
            <x-jds::list-view.item :item-key="$key" :text-value="$title">
                <x-jds::list-view.item-content>
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            @if ($folder)
                                <path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z" />
                            @else
                                <path d="M13 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V10Zm0 0v7h7" />
                            @endif
                        </svg>
                    </x-slot:icon>
                    <x-jds::list-view.item-title>{{ $title }}</x-jds::list-view.item-title>
                    <x-jds::list-view.item-description>{{ $description }}</x-jds::list-view.item-description>
                </x-jds::list-view.item-content>
            </x-jds::list-view.item>
        @endforeach
        <x-slot:empty>남은 파일이 없습니다.</x-slot:empty>
    </x-jds::list-view>
    <p id="file-result" role="status" style="margin: .5rem 0 0; font-size: .875rem;"></p>
</div>

<x-jds::action-bar id="file-actions" for="file-list" aria-label="파일 일괄 작업">
    <x-jds::action-bar.prefix>
        <x-jds::chip size="sm">
            <x-jds::chip.label><x-jds::action-bar.selection-count />개 선택</x-jds::chip.label>
        </x-jds::chip>
    </x-jds::action-bar.prefix>
    <x-jds::separator orientation="vertical" />
    <x-jds::action-bar.content>
        <x-jds::button id="list-download" variant="ghost" size="sm">다운로드</x-jds::button>
        <x-jds::button id="list-remove" variant="ghost" size="sm">삭제</x-jds::button>
    </x-jds::action-bar.content>
    <x-jds::separator orientation="vertical" />
    <x-jds::action-bar.suffix>
        <x-jds::action-bar.close-button aria-label="선택 해제" />
    </x-jds::action-bar.suffix>
</x-jds::action-bar>

<script>
    (() => {
        const list = document.getElementById('file-list');
        const result = document.getElementById('file-result');

        document.getElementById('list-download').addEventListener('click', () => {
            const titles = Array.from(list.querySelectorAll('[aria-selected="true"] [data-slot="list-view-item-title"]'), title => title.textContent.trim());
            const url = URL.createObjectURL(new Blob([titles.join('\n')], {type: 'text/plain;charset=utf-8'}));
            const link = document.createElement('a');
            link.href = url;
            link.download = 'files.txt';
            link.click();
            setTimeout(() => URL.revokeObjectURL(url), 1000);
            result.textContent = titles.length + '개 항목의 이름을 다운로드했습니다.';
        });

        document.getElementById('list-remove').addEventListener('click', () => {
            const rows = [...list.querySelectorAll('[aria-selected="true"]')];
            rows.forEach(row => row.remove());
            queueMicrotask(() => (list.querySelector('[role="row"][tabindex="0"]') ?? list).focus());
            result.textContent = rows.length + '개 항목을 삭제했습니다.';
        });
    })();
</script>
