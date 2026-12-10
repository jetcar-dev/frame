@php
    $data = [
        ['label' => 'Jan', 'revenue' => 4200],
        ['label' => 'Feb', 'revenue' => 5800],
        ['label' => 'Mar', 'revenue' => 4900],
        ['label' => 'Apr', 'revenue' => 7200],
        ['label' => 'May', 'revenue' => 6100],
        ['label' => 'Jun', 'revenue' => 8400],
        ['label' => 'Jul', 'revenue' => 7800],
        ['label' => 'Aug', 'revenue' => 9200],
        ['label' => 'Sep', 'revenue' => 8600],
        ['label' => 'Oct', 'revenue' => 10200],
        ['label' => 'Nov', 'revenue' => 9800],
        ['label' => 'Dec', 'revenue' => 11500],
    ];
@endphp

<x-jds::card style="inline-size:min(100%, 520px);border-radius:16px;--demo-chart-primary:var(--jds-accent)">
    <x-jds::card.header>
        <x-jds::card.title style="font-size:1rem">Monthly Revenue</x-jds::card.title>
    </x-jds::card.header>
    <x-jds::card.content>
        <x-jds::area-chart :data="$data" :height="200"
            :series="[['dataKey' => 'revenue', 'label' => 'Revenue', 'color' => 'var(--demo-chart-primary)']]"
            :margin="['left' => 52, 'right' => 10, 'bottom' => 30]"
            :left-axis="['domain' => [0, 12000], 'ticks' => [0, 3000, 6000, 9000, 12000], 'prefix' => '$', 'suffix' => 'k', 'divisor' => 1000]"
            aria-label="Monthly Revenue">
            <x-slot:tooltip>
                <x-jds::chart-tooltip value-prefix="$" />
            </x-slot:tooltip>
        </x-jds::area-chart>
    </x-jds::card.content>
</x-jds::card>
