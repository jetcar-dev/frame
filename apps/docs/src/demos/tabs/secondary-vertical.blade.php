@php
    $items = [
        ['account', '계정', '계정 정보와 환경 설정을 관리합니다.'],
        ['security', '보안', '비밀번호 변경과 이중 인증 설정으로 계정을 보호하세요.'],
        ['notifications', '알림', '알림을 언제 어떤 방식으로 받을지 설정하세요.'],
        ['billing', '결제', '구독과 결제 수단을 관리하세요.'],
    ];
@endphp

<x-jds::tabs style="width: 100%; max-width: 32rem;" orientation="vertical" variant="secondary">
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
