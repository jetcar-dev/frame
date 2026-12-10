@php
    $data = [
        ['label' => '1월', 'revenue' => 72],
        ['label' => '2월', 'revenue' => 94],
        ['label' => '3월', 'revenue' => 85],
        ['label' => '4월', 'revenue' => 115],
        ['label' => '5월', 'revenue' => 109],
        ['label' => '6월', 'revenue' => 136],
    ];
    $series = [
        ['dataKey' => 'revenue', 'label' => '매출 (백만원)'],
    ];
@endphp

<x-jds::area-chart :data="$data" :series="$series" aria-label="월별 매출">
    <x-slot:tooltip>
        <x-jds::chart-tooltip indicator="line" />
    </x-slot:tooltip>
</x-jds::area-chart>
