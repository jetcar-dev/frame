@php
    $gauges = [
        ['name' => 'Conversion', 'value' => 75, 'color' => 'var(--jds-chart-4)'],
        ['name' => 'Engagement', 'value' => 75, 'color' => 'var(--jds-chart-3)'],
        ['name' => 'Bounce Rate', 'value' => 35, 'color' => 'var(--jds-chart-2)'],
        ['name' => 'Errors', 'value' => 90, 'color' => 'var(--jds-danger)'],
    ];
@endphp

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,140px),1fr));width:min(100%,360px);gap:12px">
    @foreach ($gauges as $gauge)
        <x-jds::card style="border-radius:calc(var(--jds-radius) * 2)">
            <x-jds::card.header>
                <x-jds::card.title style="font-size:1rem">{{ $gauge['name'] }}</x-jds::card.title>
            </x-jds::card.header>
            <x-jds::card.content>
                <x-jds::radial-chart
                    :data="[$gauge]"
                    :width="120"
                    :height="120"
                    :inner-radius="39.5"
                    :outer-radius="47.5"
                    :bar-size="8"
                    :start-angle="225"
                    :end-angle="-45"
                    :center-value="$gauge['value'].'%'"
                    :aria-label="$gauge['name']"
                    rounded
                >
                    <x-slot:tooltip>
                        <x-jds::chart-tooltip value-suffix="%" hide-label />
                    </x-slot:tooltip>
                </x-jds::radial-chart>
            </x-jds::card.content>
        </x-jds::card>
    @endforeach
</div>
