@php
    $data = [
        ['label' => '1분기', 'orders' => 137, 'complete' => 121],
        ['label' => '2분기', 'orders' => 188, 'complete' => 169],
        ['label' => '3분기', 'orders' => 166, 'complete' => 155],
        ['label' => '4분기', 'orders' => 238, 'complete' => 214],
    ];
    $series = [
        ['dataKey' => 'orders', 'label' => '주문'],
        ['dataKey' => 'complete', 'label' => '완료'],
    ];
@endphp

<x-jds::bar-chart :data="$data" :series="$series" aria-label="분기별 주문과 완료 건수" />
