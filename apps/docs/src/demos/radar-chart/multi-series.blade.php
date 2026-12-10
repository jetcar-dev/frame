@php
    $devices = array_map(
        fn ($category, $desktop, $mobile, $tablet) => compact('category', 'desktop', 'mobile', 'tablet'),
        ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        [65, 72, 80, 78, 85, 90],
        [50, 58, 65, 70, 60, 75],
        [40, 45, 52, 48, 55, 60],
    );
    $series = [
        ['key' => 'desktop', 'label' => 'Desktop', 'color' => 'var(--jds-chart-4)', 'fillOpacity' => 0.1],
        ['key' => 'mobile', 'label' => 'Mobile', 'color' => 'var(--jds-chart-3)', 'fillOpacity' => 0.1],
        ['key' => 'tablet', 'label' => 'Tablet', 'color' => 'var(--jds-chart-1)', 'fillOpacity' => 0.1],
    ];
@endphp

<x-jds::card style="inline-size:min(100%, 480px); border-radius:calc(var(--jds-radius) * 2)">
    <x-jds::card.header style="flex-direction:row; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:4px 12px">
        <x-jds::card.title style="font-size:1rem">Device Usage</x-jds::card.title>
        <x-jds::widget.legend aria-label="Series" role="group">
            @foreach ($series as $item)
                <x-jds::widget.legend-item :color="$item['color']">{{ $item['label'] }}</x-jds::widget.legend-item>
            @endforeach
        </x-jds::widget.legend>
    </x-jds::card.header>
    <x-jds::card.content>
        <x-jds::radar-chart :data="$devices" :$series :height="300" :width="448" :outer-radius="116" :max="100" aria-label="월별 기기 사용량" />
    </x-jds::card.content>
</x-jds::card>
