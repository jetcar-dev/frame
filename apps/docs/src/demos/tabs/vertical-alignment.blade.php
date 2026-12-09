@php
    $items = [
        ['general', '일반', '계정 정보와 환경 설정을 관리합니다.'],
        ['billing', '결제', '구독과 결제 수단을 관리하세요.'],
        ['appearance', '화면', '테마와 인터페이스 밀도를 설정합니다.'],
        ['notifications', '알림', '알림을 언제 어떤 방식으로 받을지 설정하세요.'],
        ['privacy', '개인정보', '활동 공개 범위와 공유 대상을 설정합니다.'],
    ];
@endphp

<x-jds::tabs style="width: 100%; max-width: 32rem;" orientation="vertical" variant="secondary" align="start">
    <x-jds::tabs.list-container>
        <x-jds::tabs.list aria-label="설정 탭">
            @foreach ($items as [$key, $label])
                <x-jds::tabs.tab :tab-key="$key">
                    {{ $label }}
                    <x-jds::tabs.indicator />
                </x-jds::tabs.tab>
            @endforeach
        </x-jds::tabs.list>
    </x-jds::tabs.list-container>

    @foreach ($items as [$key, $label, $body])
        <x-jds::tabs.panel :tab-key="$key" style="padding-inline: 1rem; font-size: .875rem; color: var(--jds-muted);">{{ $body }}</x-jds::tabs.panel>
    @endforeach
</x-jds::tabs>
