@php
    $data = [
        ['label' => '월', 'search' => 72, 'direct' => 60],
        ['label' => '화', 'search' => 92, 'direct' => 87],
        ['label' => '수', 'search' => 85, 'direct' => 75],
        ['label' => '목', 'search' => 115, 'direct' => 78],
        ['label' => '금', 'search' => 108, 'direct' => 95],
        ['label' => '토', 'search' => 136, 'direct' => 116],
    ];
    $series = [
        ['dataKey' => 'search', 'label' => '검색'],
        ['dataKey' => 'direct', 'label' => '직접 방문'],
    ];
@endphp

<x-jds::line-chart :data="$data" :series="$series" aria-label="소스별 방문 수" />
