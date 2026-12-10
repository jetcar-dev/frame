@php
    $metrics = [
        ['총구독자', 71897, null, '+122', '전체 보기', '/subscribers'],
        ['월 매출', 45231, 'USD', '+20.1%', '보고서 보기', '/reports/revenue'],
    ];
@endphp

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, max(15.625rem, calc((100% - 12px) / 2))), 1fr)); gap: 12px; width: min(100%, 900px); padding: 24px;">
    @foreach ($metrics as [$title, $value, $currency, $change, $linkLabel, $url])
        <x-jds::kpi>
            <x-jds::kpi.header>
                <x-jds::kpi.icon status="success"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18M7 14l4-4 4 2 5-7" /></svg></x-jds::kpi.icon>
                <x-jds::kpi.title>{{ $title }}</x-jds::kpi.title>
                <x-jds::kpi.trend style="margin-inline-start: auto;">{{ $change }}</x-jds::kpi.trend>
            </x-jds::kpi.header>
            <x-jds::kpi.content>
                <x-jds::kpi.value :value="$value" :format="$currency ? 'currency' : 'decimal'" :currency="$currency" :maximum-fraction-digits="0" />
            </x-jds::kpi.content>
            <x-jds::kpi.footer><x-jds::link :href="$url">{{ $linkLabel }}</x-jds::link></x-jds::kpi.footer>
        </x-jds::kpi>
    @endforeach
</div>
