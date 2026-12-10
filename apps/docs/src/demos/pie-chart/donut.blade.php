@php
    $sources = [
        ['name' => 'Organic', 'value' => 4500, 'color' => 'var(--jds-chart-4)'],
        ['name' => 'Direct', 'value' => 3200, 'color' => 'var(--jds-chart-3)'],
        ['name' => 'Referral', 'value' => 2100, 'color' => 'var(--jds-chart-2)'],
        ['name' => 'Social', 'value' => 1400, 'color' => 'var(--jds-chart-1)'],
    ];
@endphp

<x-jds::card style="inline-size:min(100%, 360px); border-radius:calc(var(--jds-radius) * 2)">
    <x-jds::card.header>
        <x-jds::card.title style="font-size:1rem">Traffic Sources</x-jds::card.title>
    </x-jds::card.header>
    <x-jds::card.content style="gap:var(--jds-spacing)">
        <x-jds::pie-chart :data="$sources" :height="220" :width="328" :inner-radius="71.4" :outer-radius="84" :padding-angle="2" rounded aria-label="유입 경로">
            <x-jds::widget.legend style="justify-content:center;flex-wrap:wrap">
                @foreach ($sources as $source)
                    <x-jds::widget.legend-item :color="$source['color']">{{ $source['name'] }} (<x-jds::number-value :value="$source['value']" />)</x-jds::widget.legend-item>
                @endforeach
            </x-jds::widget.legend>
        </x-jds::pie-chart>
    </x-jds::card.content>
</x-jds::card>
