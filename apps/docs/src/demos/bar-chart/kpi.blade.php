@php
    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    $sales = [8, 14, 12, 19, 17, 26, 22, 31, 27, 36, 30, 36];
    $data = array_map(fn ($label, $value) => compact('label', 'value'), $months, $sales);
@endphp

<x-jds::kpi style="inline-size:min(100%, 400px)">
    <x-jds::kpi.header><x-jds::kpi.title>Monthly Sales</x-jds::kpi.title></x-jds::kpi.header>
    <x-jds::kpi.content>
        <x-jds::kpi.value :value="array_sum($sales)" />
        <x-jds::kpi.trend>3.3% <x-slot:suffix>last 30d</x-slot:suffix></x-jds::kpi.trend>
        <x-jds::bar-chart :data="$data" :height="160" :show-y-axis="false" :show-grid="false"
            :series="[['dataKey' => 'value', 'label' => 'Sales', 'size' => 16, 'radius' => 4]]"
            aria-label="월간 판매량" />
    </x-jds::kpi.content>
</x-jds::kpi>
