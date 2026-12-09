@php
    $files = [
        ['documents', 'Documents', 'Updated 2 days ago', true],
        ['photos', 'Photos', 'Updated 1 week ago', true],
        ['readme', 'README.md', 'Updated 3 hours ago', false],
        ['package', 'package.json', 'Updated Yesterday', false],
        ['src', 'src', 'Updated Just now', true],
    ];
@endphp

<div style="display: grid; gap: 2rem; grid-template-columns: repeat(auto-fit, minmax(min(100%, 12rem), 1fr)); width: min(100%, 48rem);">
    @foreach (['none' => '선택 안 함', 'single' => '단일 선택', 'multiple' => '복수 선택'] as $mode => $label)
        <section aria-label="{{ $label }}">
            <p style="margin: 0 0 .5rem; font-size: .875rem; line-height: 1.25rem; font-weight: 500;">{{ $label }}</p>
            <x-jds::list-view :aria-label="$label" :selection-mode="$mode">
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
        </section>
    @endforeach
</div>
