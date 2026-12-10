@php
    $data = [
        ['label' => 'Jan', 'sales' => 18],
        ['label' => 'Feb', 'sales' => 32],
        ['label' => 'Mar', 'sales' => 28],
        ['label' => 'Apr', 'sales' => 45],
        ['label' => 'May', 'sales' => 38],
        ['label' => 'Jun', 'sales' => 52],
        ['label' => 'Jul', 'sales' => 42],
        ['label' => 'Aug', 'sales' => 55],
        ['label' => 'Sep', 'sales' => 48],
        ['label' => 'Oct', 'sales' => 60],
        ['label' => 'Nov', 'sales' => 53],
        ['label' => 'Dec', 'sales' => 58],
    ];
@endphp

<x-jds::card style="inline-size:min(100%, 480px);border-radius:16px;--demo-chart-primary:var(--jds-accent)">
    <x-jds::card.header style="flex-direction:row;align-items:center;justify-content:space-between;gap:.5rem">
        <div>
            <x-jds::card.title style="font-size:1rem">Daily Sales</x-jds::card.title>
            <x-jds::card.description style="font-size:.75rem">Units sold per month</x-jds::card.description>
        </div>
        <x-jds::trend-chip style="min-height:20px;border-radius:999px">
            <x-slot:indicator>
                <svg aria-hidden="true" viewBox="0 0 16 16" width="12" height="12" fill="none" stroke="currentColor"><path d="m4 10 4-4 4 4" /></svg>
            </x-slot:indicator>
            12.5%
        </x-jds::trend-chip>
    </x-jds::card.header>
    <x-jds::card.content>
        <x-jds::bar-chart :data="$data" :height="200"
            :series="[['dataKey' => 'sales', 'size' => 23, 'radius' => 12, 'color' => 'var(--demo-chart-primary)']]"
            :margin="['left' => 43, 'right' => 11, 'bottom' => 30]"
            :left-axis="['domain' => [0, 60], 'ticks' => [0, 15, 30, 45, 60]]"
            aria-label="Daily Sales">
            <x-slot:tooltip>
                <x-jds::chart-tooltip value-suffix=" units" />
            </x-slot:tooltip>
        </x-jds::bar-chart>
    </x-jds::card.content>
</x-jds::card>
