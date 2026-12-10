@php
    $data = [
        ['label' => '1월', 'forecast' => 52, 'demand' => 49],
        ['label' => '2월', 'forecast' => 62, 'demand' => 54],
        ['label' => '3월', 'forecast' => 59, 'demand' => 67],
        ['label' => '4월', 'forecast' => 74, 'demand' => 66],
        ['label' => '5월', 'forecast' => 82, 'demand' => 85],
        ['label' => '6월', 'forecast' => 95, 'demand' => 89],
    ];
    $series = [
        ['dataKey' => 'forecast', 'type' => 'area', 'label' => '예상'],
        ['dataKey' => 'demand', 'type' => 'line', 'label' => '실제', 'dots' => true],
    ];
@endphp

<x-jds::composed-chart :data="$data" :series="$series" aria-label="월별 예상 수요와 실제 수요" />
