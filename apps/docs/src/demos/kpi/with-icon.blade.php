@php
    $metrics = [
        ['총 사용자', 5400, null, 'success', 'up', '+33%', 'M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m12-14a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z'],
        ['총판매액', 15400, 'USD', 'warning', 'neutral', '0.0%', 'M5 3h14a2 2 0 0 1 2 2v5H3V5a2 2 0 0 1 2-2Zm-2 7v9a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-9M7 7h.01M7 15h.01'],
        ['순이익', 10400, 'USD', 'danger', 'down', '-3.3%', 'M3 3v18h18M7 14l4-4 4 2 5-7'],
    ];
@endphp

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, max(15.625rem, calc((100% - 12px) / 2))), 1fr)); gap: 12px; width: min(100%, 900px); padding: 24px;">
    @foreach ($metrics as [$title, $value, $currency, $status, $trend, $change, $path])
        <x-jds::kpi>
            <x-jds::kpi.header>
                <x-jds::kpi.icon :status="$status"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $path }}" /></svg></x-jds::kpi.icon>
                <x-jds::kpi.title>{{ $title }}</x-jds::kpi.title>
            </x-jds::kpi.header>
            <x-jds::kpi.content>
                <x-jds::kpi.value :value="$value" :format="$currency ? 'currency' : 'decimal'" :currency="$currency" :maximum-fraction-digits="0" />
                <x-jds::kpi.trend :trend="$trend">{{ $change }}</x-jds::kpi.trend>
            </x-jds::kpi.content>
        </x-jds::kpi>
    @endforeach
</div>
