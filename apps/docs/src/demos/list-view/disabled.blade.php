@php
    $files = [
        ['documents', 'Documents', '', true],
        ['budget', 'Budget.xlsx', '', false],
        ['archive', 'Archived.zip', '', false],
        ['photos', 'Photos', '', true],
        ['backup', 'Old backup.tar', '', false],
        ['readme', 'README.md', '', false],
    ];
@endphp

<div style="width: min(100%, 28rem);">
    <x-jds::list-view aria-label="공유 파일" selection-mode="multiple" :disabled-keys="['archive', 'backup']">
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
                </x-jds::list-view.item-content>
                @if (in_array($key, ['archive', 'backup'], true))
                    <x-slot:action>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <rect x="5" y="11" width="14" height="10" rx="2" /><path d="M8 11V7a4 4 0 1 1 8 0v4" />
                        </svg>
                    </x-slot:action>
                @endif
            </x-jds::list-view.item>
        @endforeach
    </x-jds::list-view>
</div>
