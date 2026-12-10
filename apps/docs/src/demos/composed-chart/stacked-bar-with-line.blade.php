@php
    $data = [
        ['label' => '1월', 'web' => 41, 'store' => 26, 'target' => 72],
        ['label' => '2월', 'web' => 48, 'store' => 33, 'target' => 78],
        ['label' => '3월', 'web' => 56, 'store' => 38, 'target' => 92],
        ['label' => '4월', 'web' => 62, 'store' => 34, 'target' => 96],
        ['label' => '5월', 'web' => 66, 'store' => 44, 'target' => 104],
    ];
    $series = [
        ['dataKey' => 'web', 'type' => 'bar', 'label' => '온라인', 'stackId' => 'sales', 'radius' => 0],
        ['dataKey' => 'store', 'type' => 'bar', 'label' => '매장', 'stackId' => 'sales', 'radius' => 0],
        ['dataKey' => 'target', 'type' => 'line', 'label' => '목표', 'dashed' => true],
    ];
@endphp

<x-jds::composed-chart :data="$data" :series="$series" aria-label="채널별 매출과 목표" />
