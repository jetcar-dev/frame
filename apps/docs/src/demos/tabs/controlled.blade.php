@php
    $items = [
        ['overview', '개요', '프로젝트 개요와 최근 활동을 확인하세요.'],
        ['analytics', '분석', '지표를 추적하고 성과 데이터를 분석하세요.'],
        ['reports', '보고서', '상세 보고서를 만들고 내려받으세요.'],
    ];
@endphp

<x-jds::tabs style="width: 100%; max-width: 28rem;" id="controlled-tabs" selected-key="overview">
    <x-jds::tabs.list-container>
        <x-jds::tabs.list aria-label="프로젝트 옵션">
            @foreach ($items as [$key, $label])
                <x-jds::tabs.tab :tab-key="$key">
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

<script>
    document.getElementById('controlled-tabs').addEventListener('jds:tabs-change', (event) => {
        if (event.target !== event.currentTarget) return;
        const {key} = event.detail;
        event.currentTarget.dispatchEvent(new CustomEvent('jds:tabs-set-selected', {bubbles: true, detail: {key}}));
    });
</script>
