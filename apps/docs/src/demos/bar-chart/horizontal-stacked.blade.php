@php
    $data = [
        ['label' => '서울', 'web' => 180, 'store' => 90],
        ['label' => '경기', 'web' => 153, 'store' => 78],
        ['label' => '부산', 'web' => 101, 'store' => 59],
        ['label' => '대전', 'web' => 86, 'store' => 40],
    ];
    $series = [
        ['dataKey' => 'web', 'label' => '온라인', 'stackId' => 'orders', 'radius' => 0],
        ['dataKey' => 'store', 'label' => '매장', 'stackId' => 'orders', 'radius' => 0],
    ];
@endphp

<x-jds::bar-chart :data="$data" :series="$series" orientation="horizontal" :height="220" aria-label="지역별 온라인·매장 주문 수" />
