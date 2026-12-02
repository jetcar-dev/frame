<style>
    .indicator-examples .indicator-vertical-stroke { display: block; }
    .indicator-examples .jds-accordion__trigger[aria-expanded="true"] .indicator-vertical-stroke { display: none; }
</style>

<x-jds::accordion variant="surface" class="indicator-examples" style="width: 100%; max-width: 28rem;">
    @foreach ([
        ['더하기·빼기 아이콘', '항목을 펼치면 더하기 아이콘이 빼기 아이콘으로 바뀝니다.', 'M4 8h8'],
        ['원형 화살표 아이콘', '원형 화살표에도 기본 회전 동작이 적용됩니다.', 'M8 14a6 6 0 1 0 0-12 6 6 0 0 0 0 12ZM5.5 7l2.5 2.5L10.5 7'],
        ['이중 화살표 아이콘', '이중 화살표도 항목을 펼치면 회전합니다.', 'm4 4 4 4 4-4m-8 4 4 4 4-4'],
    ] as $index => [$title, $body, $path])
        <x-jds::accordion.item>
            <x-jds::accordion.heading>
                <x-jds::accordion.trigger>
                    {{ $title }}
                    <x-jds::accordion.indicator>
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="{{ $path }}" />
                            @if ($index === 0)
                                <path class="indicator-vertical-stroke" d="M8 4v8" />
                            @endif
                        </svg>
                    </x-jds::accordion.indicator>
                </x-jds::accordion.trigger>
            </x-jds::accordion.heading>
            <x-jds::accordion.panel>
                <x-jds::accordion.body>{{ $body }}</x-jds::accordion.body>
            </x-jds::accordion.panel>
        </x-jds::accordion.item>
    @endforeach
</x-jds::accordion>
