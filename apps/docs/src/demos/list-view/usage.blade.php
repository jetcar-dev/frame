@php
    $files = [
        ['documents', 'Documents', 'Updated 2 days ago', true],
        ['photos', 'Photos', 'Updated 1 week ago', true],
        ['readme', 'README.md', 'Updated 3 hours ago', false],
        ['package', 'package.json', 'Updated Yesterday', false],
        ['src', 'src', 'Updated Just now', true],
        ['public', 'public', 'Updated 5 days ago', true],
    ];
@endphp

<div style="width: min(100%, 28rem);">
    <x-jds::list-view aria-label="파일 및 폴더" selection-mode="multiple">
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
    </x-jds::list-view>
</div>
