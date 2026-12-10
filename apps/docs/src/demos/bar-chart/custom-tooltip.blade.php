@php
    $data = [
        ['label' => '월', 'value' => 69],
        ['label' => '화', 'value' => 91],
        ['label' => '수', 'value' => 85],
        ['label' => '목', 'value' => 110],
        ['label' => '금', 'value' => 103],
    ];
    $series = [
        ['dataKey' => 'value', 'label' => '처리 (건)'],
    ];
@endphp

<x-jds::bar-chart :data="$data" :series="$series" aria-label="요일별 처리 건수">
    <x-slot:tooltip>
        <x-jds::chart-tooltip indicator="dashed" />
    </x-slot:tooltip>
</x-jds::bar-chart>
