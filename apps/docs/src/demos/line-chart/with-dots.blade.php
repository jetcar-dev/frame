@php
    $data = [
        ['label' => '1월', 'value' => 44],
        ['label' => '2월', 'value' => 53],
        ['label' => '3월', 'value' => 48],
        ['label' => '4월', 'value' => 73],
        ['label' => '5월', 'value' => 65],
        ['label' => '6월', 'value' => 82],
    ];
    $series = [
        ['dataKey' => 'value', 'label' => '측정값', 'curve' => 'linear', 'dots' => true],
    ];
@endphp

<x-jds::line-chart :data="$data" :series="$series" aria-label="실제 측정 지점" />
