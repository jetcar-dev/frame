@php
    $data = [
        ['label' => '1월', 'orders' => 93, 'forecast' => 105],
        ['label' => '2월', 'orders' => 127, 'forecast' => 123],
        ['label' => '3월', 'orders' => 111, 'forecast' => 135],
        ['label' => '4월', 'orders' => 156, 'forecast' => 146],
        ['label' => '5월', 'orders' => 168, 'forecast' => 162],
        ['label' => '6월', 'orders' => 181, 'forecast' => 190],
    ];
    $series = [
        ['dataKey' => 'orders', 'type' => 'bar', 'label' => '주문'],
        ['dataKey' => 'forecast', 'type' => 'area', 'label' => '예상 주문'],
    ];
@endphp

<x-jds::composed-chart :data="$data" :series="$series" aria-label="월별 주문과 예상 주문" />
