@php
    $data = [
        ['label' => '1주', 'current' => 52, 'prior' => 34],
        ['label' => '2주', 'current' => 79, 'prior' => 65],
        ['label' => '3주', 'current' => 68, 'prior' => 58],
        ['label' => '4주', 'current' => 96, 'prior' => 83],
    ];
    $series = [
        ['dataKey' => 'current', 'label' => '이번 달'],
        ['dataKey' => 'prior', 'label' => '지난달', 'dashed' => true],
    ];
@endphp

<x-jds::line-chart :data="$data" :series="$series" aria-label="이번 달과 지난달 추이" />
