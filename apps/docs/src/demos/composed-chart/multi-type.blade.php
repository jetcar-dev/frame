@php
    $data = [
        ['label' => '1월', 'orders' => 52, 'target' => 61, 'forecast' => 73, 'capacity' => 91],
        ['label' => '2월', 'orders' => 62, 'target' => 70, 'forecast' => 75, 'capacity' => 99],
        ['label' => '3월', 'orders' => 60, 'target' => 81, 'forecast' => 89, 'capacity' => 112],
        ['label' => '4월', 'orders' => 72, 'target' => 89, 'forecast' => 91, 'capacity' => 126],
        ['label' => '5월', 'orders' => 89, 'target' => 97, 'forecast' => 104, 'capacity' => 134],
        ['label' => '6월', 'orders' => 94, 'target' => 101, 'forecast' => 115, 'capacity' => 142],
    ];
    $series = [
        ['dataKey' => 'orders', 'type' => 'bar', 'label' => '처리량'],
        ['dataKey' => 'target', 'type' => 'line', 'label' => '목표', 'dashed' => true],
        ['dataKey' => 'forecast', 'type' => 'line', 'label' => '예상', 'dots' => true],
        ['dataKey' => 'capacity', 'type' => 'area', 'label' => '수용 가능량'],
    ];
@endphp

<x-jds::composed-chart :data="$data" :series="$series" aria-label="월별 처리량, 목표와 범위" />
