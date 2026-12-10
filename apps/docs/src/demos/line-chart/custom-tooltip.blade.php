@php
    $data = [
        ['label' => '1주', 'value' => 64],
        ['label' => '2주', 'value' => 72],
        ['label' => '3주', 'value' => 69],
        ['label' => '4주', 'value' => 87],
    ];
    $series = [
        ['dataKey' => 'value', 'label' => '완료 (건)'],
    ];
@endphp

<x-jds::line-chart :data="$data" :series="$series" aria-label="주간 완료 수">
    <x-slot:tooltip>
        <x-jds::chart-tooltip indicator="none" />
    </x-slot:tooltip>
</x-jds::line-chart>
