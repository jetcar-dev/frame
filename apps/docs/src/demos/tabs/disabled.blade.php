@php
    $items = [
        ['active', '사용 가능', '이 탭을 선택할 수 있습니다.'],
        ['disabled', '비활성', '이 내용에는 접근할 수 없습니다.'],
        ['available', '다른 옵션', '이 탭도 선택할 수 있습니다.'],
    ];
@endphp

<x-jds::tabs style="width: 100%; max-width: 28rem;">
    <x-jds::tabs.list-container>
        <x-jds::tabs.list aria-label="프로젝트 옵션">
            @foreach ($items as [$key, $label])
                <x-jds::tabs.tab :tab-key="$key" :is-disabled="$key === 'disabled'">
                    {{ $label }}
                    <x-jds::tabs.indicator />
                </x-jds::tabs.tab>
            @endforeach
        </x-jds::tabs.list>
    </x-jds::tabs.list-container>

    @foreach ($items as [$key, $label, $body])
        <x-jds::tabs.panel :tab-key="$key" style="padding-top: 1rem;">{{ $body }}</x-jds::tabs.panel>
    @endforeach
</x-jds::tabs>
