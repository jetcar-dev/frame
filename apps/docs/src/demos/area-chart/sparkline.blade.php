@php
    $data = [
        ['label' => '월', 'value' => 20],
        ['label' => '화', 'value' => 29],
        ['label' => '수', 'value' => 25],
        ['label' => '목', 'value' => 39],
        ['label' => '금', 'value' => 36],
        ['label' => '토', 'value' => 48],
    ];
@endphp

<x-jds::area-chart :data="$data" :sparkline="true" :height="80" aria-label="최근 6일 방문 추이" />
