@php
    $platforms = array_map(
        fn ($category, $teamA, $teamB) => compact('category', 'teamA', 'teamB'),
        ['Speed', 'Reliability', 'Security', 'UX', 'Performance', 'Scalability'],
        [85, 78, 90, 72, 88, 65],
        [70, 88, 75, 82, 68, 80],
    );
    $series = [
        ['key' => 'teamA', 'label' => 'Team A', 'color' => 'var(--jds-chart-3)', 'fillOpacity' => 0.15, 'dotRadius' => 3],
        ['key' => 'teamB', 'label' => 'Team B', 'color' => 'var(--jds-chart-1)', 'fillOpacity' => 0.15, 'dotRadius' => 3],
    ];
@endphp

<x-jds::card style="inline-size:min(100%, 460px); border-radius:calc(var(--jds-radius) * 2)">
    <x-jds::card.header style="flex-direction:row; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:4px 12px">
        <x-jds::card.title style="font-size:1rem">Platform Comparison</x-jds::card.title>
        <x-jds::widget.legend aria-label="Series" role="group">
            @foreach ($series as $item)
                <x-jds::widget.legend-item :color="$item['color']">{{ $item['label'] }}</x-jds::widget.legend-item>
            @endforeach
        </x-jds::widget.legend>
    </x-jds::card.header>
    <x-jds::card.content>
        <x-jds::radar-chart :data="$platforms" :$series :height="300" :width="428" :outer-radius="116" :max="100" aria-label="플랫폼별 팀 비교" />
    </x-jds::card.content>
</x-jds::card>
