@php
    $data = [
        ['label' => '1월', 'desktop' => 140, 'mobile' => 72],
        ['label' => '2월', 'desktop' => 181, 'mobile' => 98],
        ['label' => '3월', 'desktop' => 148, 'mobile' => 119],
        ['label' => '4월', 'desktop' => 228, 'mobile' => 131],
        ['label' => '5월', 'desktop' => 198, 'mobile' => 159],
        ['label' => '6월', 'desktop' => 270, 'mobile' => 182],
    ];
    $series = [
        ['dataKey' => 'desktop', 'label' => '데스크톱'],
        ['dataKey' => 'mobile', 'label' => '모바일'],
    ];
@endphp

<x-jds::area-chart :data="$data" :series="$series" aria-label="기기별 방문 수" />
