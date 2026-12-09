@php
    $examples = [
        ['전체 Accordion 비활성화', true, [
            ['비활성 항목 1', 'Accordion이 비활성화되어 이 내용을 열 수 없습니다.', false],
            ['비활성 항목 2', 'Accordion이 비활성화되어 이 내용을 열 수 없습니다.', false],
        ]],
        ['개별 항목 비활성화', false, [
            ['활성 항목', '이 항목을 접거나 펼칠 수 있습니다.', false],
            ['비활성 항목', '항목이 비활성화되어 이 내용을 열 수 없습니다.', true],
            ['또 다른 활성 항목', '이 항목도 접거나 펼칠 수 있습니다.', false],
        ]],
    ];
@endphp

<div style="display: grid; gap: 2rem; width: 100%; max-width: 28rem;">
    @foreach ($examples as [$heading, $groupDisabled, $items])
        <section>
            <h3 style="margin: 0 0 .5rem; color: var(--jds-muted); font-size: .875rem; font-weight: 500;">{{ $heading }}</h3>
            <x-jds::accordion :is-disabled="$groupDisabled">
                @foreach ($items as [$title, $body, $itemDisabled])
                    <x-jds::accordion.item :is-disabled="$itemDisabled">
                        <x-jds::accordion.heading level="4">
                            <x-jds::accordion.trigger>
                                {{ $title }}
                                <x-jds::accordion.indicator />
                            </x-jds::accordion.trigger>
                        </x-jds::accordion.heading>
                        <x-jds::accordion.panel>
                            <x-jds::accordion.body>{{ $body }}</x-jds::accordion.body>
                        </x-jds::accordion.panel>
                    </x-jds::accordion.item>
                @endforeach
            </x-jds::accordion>
        </section>
    @endforeach
</div>
