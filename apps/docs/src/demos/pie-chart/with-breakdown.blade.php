@php
    $plans = [
        ['name' => 'Enterprise', 'value' => 340, 'color' => 'var(--jds-chart-4)'],
        ['name' => 'Pro', 'value' => 520, 'color' => 'var(--jds-chart-3)'],
        ['name' => 'Starter', 'value' => 280, 'color' => 'var(--jds-chart-2)'],
    ];
@endphp

<x-jds::card style="inline-size:min(100%, 460px); border-radius:calc(var(--jds-radius) * 2)">
    <x-jds::card.header>
        <x-jds::card.title style="font-size:1rem">Users by Plan</x-jds::card.title>
    </x-jds::card.header>
    <x-jds::card.content style="gap:var(--jds-spacing)">
        <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:16px">
            <x-jds::pie-chart :data="$plans" :height="180" :width="180" :inner-radius="57.8" :outer-radius="68" :padding-angle="2" rounded center-value="1,140" center-label="Total" aria-label="요금제별 사용자 수" style="flex:0 1 180px" />
            <ul style="display:grid;flex:1 0 min(100%,180px);gap:8px;margin:0;padding:0;list-style:none;font-size:.875rem">
                @foreach ($plans as $plan)
                    <li style="display:flex;align-items:center;justify-content:space-between">
                        <x-jds::widget.legend-item :color="$plan['color']">{{ $plan['name'] }}</x-jds::widget.legend-item>
                        <span><x-jds::number-value :value="$plan['value']" /> <span style="color:var(--jds-muted)">(<x-jds::number-value :value="$plan['value'] / array_sum(array_column($plans, 'value'))" format="percent" :maximum-fraction-digits="1" />)</span></span>
                    </li>
                @endforeach
            </ul>
        </div>
    </x-jds::card.content>
</x-jds::card>
