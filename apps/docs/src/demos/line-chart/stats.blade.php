@php
    $metrics = [
        ['Revenue', 228441, 'USD'],
        ['Expenses', 25108, 'USD'],
        ['Sales', 458, null],
    ];
    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    $revenue = [4200, 5800, 4900, 7200, 6100, 8400, 7800, 9200, 8600, 10200, 9800, 11500];
    $data = array_map(fn ($label, $value) => compact('label', 'value'), $months, $revenue);
@endphp

<div style="display:grid; grid-template-columns:minmax(0,1fr); inline-size:min(100%, 700px); gap:.75rem">
    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(min(100%, 11.5rem),1fr)); gap:.75rem">
        @foreach ($metrics as [$title, $value, $currency])
            <x-jds::kpi style="gap:0">
                <x-jds::kpi.header><x-jds::kpi.title>{{ $title }}</x-jds::kpi.title></x-jds::kpi.header>
                <x-jds::kpi.content>
                    <x-jds::kpi.value :value="$value" :format="$currency ? 'currency' : 'decimal'" :currency="$currency" :maximum-fraction-digits="0" />
                    <x-jds::kpi.trend>3.3%</x-jds::kpi.trend>
                </x-jds::kpi.content>
            </x-jds::kpi>
        @endforeach
    </div>
    <x-jds::card style="border-radius:calc(var(--jds-radius) * 2)">
        <x-jds::card.header>
            <x-jds::card.title style="font-size:1rem">Monthly Revenue</x-jds::card.title>
        </x-jds::card.header>
        <x-jds::card.content>
            <x-jds::line-chart :data="$data" :height="200"
                :series="[['dataKey' => 'value', 'label' => 'Revenue', 'valuePrefix' => '$']]"
                :left-axis="['domain' => [0, 12000], 'ticks' => [0, 3000, 6000, 9000, 12000], 'prefix' => '$', 'suffix' => 'k', 'divisor' => 1000]"
                aria-label="월별 매출" />
        </x-jds::card.content>
    </x-jds::card>
</div>
