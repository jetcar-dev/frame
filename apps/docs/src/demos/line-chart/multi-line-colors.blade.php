@php
    $data = [
        ['label' => '1월', 'desktop' => 145, 'mobile' => 92, 'tablet' => 43],
        ['label' => '2월', 'desktop' => 159, 'mobile' => 133, 'tablet' => 61],
        ['label' => '3월', 'desktop' => 147, 'mobile' => 126, 'tablet' => 70],
        ['label' => '4월', 'desktop' => 182, 'mobile' => 149, 'tablet' => 75],
        ['label' => '5월', 'desktop' => 193, 'mobile' => 175, 'tablet' => 79],
        ['label' => '6월', 'desktop' => 212, 'mobile' => 188, 'tablet' => 84],
    ];
    $series = [
        ['dataKey' => 'desktop', 'label' => '데스크톱', 'color' => 'var(--jds-chart-1)'],
        ['dataKey' => 'mobile', 'label' => '모바일', 'color' => 'var(--jds-chart-3)'],
        ['dataKey' => 'tablet', 'label' => '태블릿', 'color' => 'var(--jds-chart-5)'],
    ];
@endphp

<x-jds::line-chart :data="$data" :series="$series" aria-label="기기별 방문 수" />
