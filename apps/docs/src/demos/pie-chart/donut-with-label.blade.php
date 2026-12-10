@php
    $storage = [
        ['name' => 'Documents', 'value' => 42, 'color' => 'var(--jds-chart-4)'],
        ['name' => 'Media', 'value' => 28, 'color' => 'var(--jds-chart-3)'],
        ['name' => 'Apps', 'value' => 18, 'color' => 'var(--jds-chart-2)'],
        ['name' => 'Other', 'value' => 12, 'color' => 'var(--jds-chart-1)'],
    ];
@endphp

<x-jds::card style="inline-size:min(100%, 360px); border-radius:calc(var(--jds-radius) * 2)">
    <x-jds::card.header>
        <x-jds::card.title style="font-size:1rem">Storage Usage</x-jds::card.title>
        <x-jds::card.description style="font-size:.75rem">100 GB of 128 GB used</x-jds::card.description>
    </x-jds::card.header>
    <x-jds::card.content style="gap:var(--jds-spacing)">
        <x-jds::pie-chart :data="$storage" :height="220" :width="220" :inner-radius="71.4" :outer-radius="84" :padding-angle="2" rounded center-value="100" center-label="GB used" aria-label="저장 공간 사용량">
            <x-jds::widget.legend style="justify-content:center;flex-wrap:wrap">
                @foreach ($storage as $entry)
                    <x-jds::widget.legend-item :color="$entry['color']">{{ $entry['name'] }} (<x-jds::number-value :value="$entry['value']" format="unit" unit="gigabyte" />)</x-jds::widget.legend-item>
                @endforeach
            </x-jds::widget.legend>
        </x-jds::pie-chart>
    </x-jds::card.content>
</x-jds::card>
