@php
    $data = [
        ['label' => '월', 'value' => 43],
        ['label' => '화', 'value' => 57],
        ['label' => '수', 'value' => 52],
        ['label' => '목', 'value' => 65],
        ['label' => '금', 'value' => 61],
        ['label' => '토', 'value' => 75],
    ];
@endphp

<x-jds::line-chart :data="$data" :sparkline="true" :height="80" aria-label="최근 6일 참여 추이" />
