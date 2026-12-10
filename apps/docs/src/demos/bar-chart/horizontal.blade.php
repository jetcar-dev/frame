@php
    $data = [
        ['label' => '서울', 'value' => 224],
        ['label' => '경기', 'value' => 192],
        ['label' => '부산', 'value' => 133],
        ['label' => '대전', 'value' => 92],
    ];
    $series = [
        ['dataKey' => 'value', 'label' => '주문'],
    ];
@endphp

<x-jds::bar-chart :data="$data" :series="$series" orientation="horizontal" :height="220" aria-label="지역별 주문 수" />
