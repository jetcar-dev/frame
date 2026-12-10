@php
    $metrics = [
        ['Total Revenue', 228451, 'currency', 'USD', 'up', '3.3%', 'last 30d', [22, 28, 26, 34, 32, 42]],
        ['Bounce Rate', .423, 'percent', null, 'down', '5.9%', 'vs last 7d', [51, 47, 49, 45, 46, 42]],
        ['Active Users', 100000, 'decimal', null, 'up', '10.9%', 'this month', [10, 14, 13, 18, 17, 24]],
    ];
@endphp

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(min(100%, 18rem),1fr)); inline-size:min(100%, 710px); gap:.75rem">
    @foreach ($metrics as [$title, $value, $format, $currency, $trend, $change, $period, $history])
        @php
            $data = array_map(fn ($index, $point) => ['label' => ($index + 1).'일', 'value' => $point], array_keys($history), $history);
            $color = $trend === 'down' ? 'var(--jds-danger)' : 'var(--jds-success)';
        @endphp
        <x-jds::kpi>
            <x-jds::kpi.header>
                <x-jds::kpi.title>{{ $title }}</x-jds::kpi.title>
            </x-jds::kpi.header>
            <x-jds::kpi.content style="grid-template-columns:minmax(0, 1.2fr) minmax(0, 1fr)">
                <div>
                    <x-jds::kpi.value :value="$value" :format="$format" :currency="$currency"
                        :maximum-fraction-digits="$format === 'percent' ? 1 : 0" />
                    <x-jds::kpi.trend :trend="$trend">
                        {{ $change }}
                        <x-slot:suffix>{{ $period }}</x-slot:suffix>
                    </x-jds::kpi.trend>
                </div>
                <x-jds::kpi.chart placement="inline" :height="70">
                    <x-jds::area-chart :data="$data" :height="70" sparkline
                        :series="[['dataKey' => 'value', 'label' => $title, 'color' => $color]]"
                        :aria-label="$title.' 추이'" />
                </x-jds::kpi.chart>
            </x-jds::kpi.content>
        </x-jds::kpi>
    @endforeach
</div>
