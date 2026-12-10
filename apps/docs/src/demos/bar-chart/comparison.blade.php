@php
    $data = [
        ['label' => '1월', 'current' => 25, 'prior' => -8],
        ['label' => '2월', 'current' => 32, 'prior' => 21],
        ['label' => '3월', 'current' => -14, 'prior' => 12],
        ['label' => '4월', 'current' => 48, 'prior' => 33],
        ['label' => '5월', 'current' => 35, 'prior' => 24],
        ['label' => '6월', 'current' => 52, 'prior' => 40],
    ];
    $series = [
        ['dataKey' => 'current', 'label' => '올해'],
        ['dataKey' => 'prior', 'label' => '작년'],
    ];
@endphp

<x-jds::bar-chart :data="$data" :series="$series" aria-label="월별 순증 비교" />
