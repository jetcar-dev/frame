@php
    $metrics = array_map(
        fn ($category, $current, $target) => ['category' => $category, 'current' => $current, 'target' => $target],
        ['Speed', 'Reliability', 'Security', 'UX', 'Performance', 'Scalability'],
        [85, 78, 90, 72, 88, 65],
        [70, 88, 75, 82, 68, 80],
    );
    $series = [
        ['key' => 'current', 'label' => 'Current', 'color' => 'var(--jds-chart-4)', 'fillOpacity' => 0.15, 'dotRadius' => 3],
        ['key' => 'target', 'label' => 'Target', 'color' => 'var(--jds-chart-1)', 'fillOpacity' => 0.15, 'dotRadius' => 3, 'dashed' => true],
    ];
@endphp

<x-jds::card style="inline-size:min(100%, 460px); border-radius:calc(var(--jds-radius) * 2)">
    <x-jds::card.header style="flex-direction:row; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:4px 12px">
        <x-jds::card.title style="font-size:1rem">Sprint Velocity</x-jds::card.title>
        <x-jds::widget.legend aria-label="Series" role="group">
            @foreach ($series as $item)
                <x-jds::widget.legend-item :color="$item['color']">{{ $item['label'] }}</x-jds::widget.legend-item>
            @endforeach
        </x-jds::widget.legend>
    </x-jds::card.header>
    <x-jds::card.content>
        <x-jds::radar-chart :data="$metrics" :$series :height="300" :width="428" :outer-radius="116" :max="100" show-radius-axis aria-label="현재 성과와 목표" />
    </x-jds::card.content>
</x-jds::card>
