@php
    $storage = [
        ['name' => 'Documents', 'value' => 42, 'displayValue' => '42 GB', 'color' => 'var(--jds-chart-4)'],
        ['name' => 'Media', 'value' => 28, 'displayValue' => '28 GB', 'color' => 'var(--jds-chart-3)'],
        ['name' => 'System', 'value' => 18, 'displayValue' => '18 GB', 'color' => 'var(--jds-chart-2)'],
    ];
@endphp

<x-jds::card style="inline-size:min(100%, 320px); border-radius:calc(var(--jds-radius) * 2)">
    <x-jds::card.header>
        <x-jds::card.title style="font-size:1rem">Storage Breakdown</x-jds::card.title>
        <x-jds::card.description style="font-size:.75rem">88 GB of 128 GB used</x-jds::card.description>
    </x-jds::card.header>
    <x-jds::card.content style="gap:var(--jds-spacing)">
        <x-jds::radial-chart
            :data="$storage"
            :max="42"
            :width="180"
            :height="180"
            :inner-radius="33.5"
            :outer-radius="84.5"
            rounded
            center-value="88"
            center-label="GB used"
            aria-label="저장 공간 항목별 분포"
        >
            <ul style="display:grid;gap:8px;margin:8px 0 0;padding:0;list-style:none;font-size:.875rem">
                @foreach ($storage as $item)
                    <li style="display:flex;justify-content:space-between;gap:12px">
                        <x-jds::widget.legend-item :color="$item['color']">{{ $item['name'] }}</x-jds::widget.legend-item>
                        <x-jds::number-value :value="$item['value']" format="unit" unit="gigabyte" />
                    </li>
                @endforeach
            </ul>
        </x-jds::radial-chart>
    </x-jds::card.content>
</x-jds::card>
