@php
    $data = [
        ['label' => '1월', 'organic' => 120, 'referral' => 74],
        ['label' => '2월', 'organic' => 179, 'referral' => 128],
        ['label' => '3월', 'organic' => 152, 'referral' => 96],
        ['label' => '4월', 'organic' => 214, 'referral' => 158],
        ['label' => '5월', 'organic' => 183, 'referral' => 148],
        ['label' => '6월', 'organic' => 253, 'referral' => 180],
    ];
    $series = [
        ['dataKey' => 'organic', 'label' => '검색', 'stackId' => 'visits'],
        ['dataKey' => 'referral', 'label' => '추천', 'stackId' => 'visits'],
    ];
@endphp

<x-jds::area-chart :data="$data" :series="$series" aria-label="유입 경로별 방문 수" />
