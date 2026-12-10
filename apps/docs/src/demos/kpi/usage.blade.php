@php
    $metrics = [
        ['총매출', 228451, 'USD', 'up', '+33%'],
        ['총비용', 71887, 'USD', 'down', '+13.0%'],
        ['총이익', 156540, 'USD', 'neutral', '0.0%'],
        ['신규 고객', 1234, null, 'up', '+1.0%'],
    ];
@endphp

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, max(15.625rem, calc((100% - 12px) / 2))), 1fr)); gap: 12px; width: min(100%, 900px); padding: 24px;">
    @foreach ($metrics as [$title, $value, $currency, $trend, $change])
        <x-jds::kpi role="group" :aria-label="$title">
            <x-jds::kpi.header><x-jds::kpi.title>{{ $title }}</x-jds::kpi.title></x-jds::kpi.header>
            <x-jds::kpi.content>
                <x-jds::kpi.value :value="$value" :format="$currency ? 'currency' : 'decimal'" :currency="$currency" :maximum-fraction-digits="0" />
                <x-jds::kpi.trend :trend="$trend">{{ $change }}</x-jds::kpi.trend>
            </x-jds::kpi.content>
        </x-jds::kpi>
    @endforeach
</div>
