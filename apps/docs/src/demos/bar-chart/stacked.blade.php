@php
    $data = [
        ['label' => '1분기', 'web' => 98, 'store' => 63],
        ['label' => '2분기', 'web' => 134, 'store' => 75],
        ['label' => '3분기', 'web' => 117, 'store' => 69],
        ['label' => '4분기', 'web' => 176, 'store' => 101],
    ];
    $series = [
        ['dataKey' => 'web', 'label' => '온라인', 'stackId' => 'orders', 'radius' => 0],
        ['dataKey' => 'store', 'label' => '매장', 'stackId' => 'orders', 'radius' => 0],
    ];
@endphp

<x-jds::bar-chart :data="$data" :series="$series" aria-label="채널별 분기 주문 수" />
