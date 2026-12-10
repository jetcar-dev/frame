@php
    $browsers = [
        ['name' => 'Chrome', 'value' => 62, 'color' => 'var(--jds-chart-4)'],
        ['name' => 'Safari', 'value' => 19, 'color' => 'var(--jds-chart-3)'],
        ['name' => 'Firefox', 'value' => 10, 'color' => 'var(--jds-chart-2)'],
        ['name' => 'Edge', 'value' => 9, 'color' => 'var(--jds-chart-1)'],
    ];
@endphp

<x-jds::card style="inline-size:min(100%, 360px); border-radius:calc(var(--jds-radius) * 2)">
    <x-jds::card.header>
        <x-jds::card.title style="font-size:1rem">Market Share</x-jds::card.title>
    </x-jds::card.header>
    <x-jds::card.content style="gap:var(--jds-spacing)">
        <x-jds::pie-chart :data="$browsers" :height="220" :width="328" :outer-radius="90" aria-label="브라우저 시장 점유율">
            <x-slot:tooltip>
                <x-jds::chart-tooltip indicator="line" value-suffix="%" hide-label />
            </x-slot:tooltip>
            <x-jds::widget.legend style="justify-content:center">
                @foreach ($browsers as $browser)
                    <x-jds::widget.legend-item :color="$browser['color']">{{ $browser['name'] }}</x-jds::widget.legend-item>
                @endforeach
            </x-jds::widget.legend>
        </x-jds::pie-chart>
    </x-jds::card.content>
</x-jds::card>
