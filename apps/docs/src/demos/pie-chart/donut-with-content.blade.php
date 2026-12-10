@php
    $devices = [
        ['name' => 'Mobile', 'value' => 2800, 'color' => 'var(--jds-chart-4)'],
        ['name' => 'Desktop', 'value' => 1200, 'color' => 'var(--jds-chart-3)'],
        ['name' => 'Tablet', 'value' => 500, 'color' => 'var(--jds-chart-2)'],
    ];
@endphp

<x-jds::card style="inline-size:min(100%, 360px); border-radius:calc(var(--jds-radius) * 2)">
    <x-jds::card.header>
        <x-jds::card.title style="font-size:1rem">Connected Devices</x-jds::card.title>
    </x-jds::card.header>
    <x-jds::card.content style="gap:var(--jds-spacing)">
        <x-jds::pie-chart :data="$devices" :height="240" :width="240" :inner-radius="74" :outer-radius="88" :padding-angle="2" rounded aria-label="연결된 기기">
            <x-slot:center>
                <x-jds::number-value :value="array_sum(array_column($devices, 'value'))" notation="compact" :maximum-fraction-digits="1" style="font-size:1.5rem; font-weight:700" />
                <span style="color:var(--jds-muted);font-size:.75rem">Devices</span>
            </x-slot:center>
            <ul style="display:grid;gap:8px;margin:0;padding:0;list-style:none;font-size:.875rem">
                @foreach ($devices as $device)
                    <li style="display:flex;align-items:center;justify-content:space-between">
                        <x-jds::widget.legend-item :color="$device['color']">{{ $device['name'] }}</x-jds::widget.legend-item>
                        <span><x-jds::number-value :value="$device['value']" /> <span style="color:var(--jds-muted)">(<x-jds::number-value :value="$device['value'] / array_sum(array_column($devices, 'value'))" format="percent" :maximum-fraction-digits="0" />)</span></span>
                    </li>
                @endforeach
            </ul>
        </x-jds::pie-chart>
    </x-jds::card.content>
</x-jds::card>
