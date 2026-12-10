@php
    $skills = array_map(
        fn ($name, $score) => ['category' => $name, 'value' => $score],
        ['Design', 'Frontend', 'Backend', 'DevOps', 'Testing', 'Leadership'],
        [86, 92, 74, 65, 78, 70],
    );
    $series = [['key' => 'value', 'label' => 'Score', 'color' => 'var(--jds-chart-3)', 'fillOpacity' => 0, 'dotRadius' => 4]];
@endphp

<x-jds::card style="inline-size:min(100%, 420px); border-radius:calc(var(--jds-radius) * 2)">
    <x-jds::card.header>
        <x-jds::card.title style="font-size:1rem">Performance Metrics</x-jds::card.title>
    </x-jds::card.header>
    <x-jds::card.content>
        <x-jds::radar-chart :data="$skills" :$series :height="280" :width="388" :outer-radius="108" :max="100" aria-label="점과 윤곽선으로 표시한 성과 지표" />
    </x-jds::card.content>
</x-jds::card>
