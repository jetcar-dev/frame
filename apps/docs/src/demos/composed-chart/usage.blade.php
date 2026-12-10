@php
    $data = [
        ['label' => 'Jan', 'revenue' => 4200, 'orders' => 320],
        ['label' => 'Feb', 'revenue' => 5800, 'orders' => 450],
        ['label' => 'Mar', 'revenue' => 4900, 'orders' => 380],
        ['label' => 'Apr', 'revenue' => 7200, 'orders' => 520],
        ['label' => 'May', 'revenue' => 6100, 'orders' => 480],
        ['label' => 'Jun', 'revenue' => 8400, 'orders' => 600],
        ['label' => 'Jul', 'revenue' => 7800, 'orders' => 550],
        ['label' => 'Aug', 'revenue' => 9200, 'orders' => 680],
        ['label' => 'Sep', 'revenue' => 8600, 'orders' => 620],
        ['label' => 'Oct', 'revenue' => 10200, 'orders' => 750],
        ['label' => 'Nov', 'revenue' => 9800, 'orders' => 700],
        ['label' => 'Dec', 'revenue' => 11500, 'orders' => 820],
    ];
@endphp

<x-jds::card style="inline-size:100%; border-radius:calc(var(--jds-radius) * 2); --demo-chart-secondary:oklch(from var(--jds-accent) calc(l - .24) c h)">
    <x-jds::card.header>
        <x-jds::card.title style="font-size:1rem">Revenue &amp; Orders</x-jds::card.title>
        <x-jds::widget.legend role="group" aria-label="Series">
            <x-jds::widget.legend-item color="var(--jds-accent)">Revenue</x-jds::widget.legend-item>
            <x-jds::widget.legend-item color="var(--demo-chart-secondary)">Orders</x-jds::widget.legend-item>
        </x-jds::widget.legend>
    </x-jds::card.header>
    <x-jds::card.content>
        <x-jds::composed-chart :data="$data" :height="260"
            :series="[
                ['dataKey' => 'revenue', 'type' => 'bar', 'label' => 'Revenue', 'size' => 15, 'radius' => [4, 4, 0, 0], 'color' => 'var(--jds-accent)', 'valuePrefix' => '$'],
                ['dataKey' => 'orders', 'type' => 'line', 'label' => 'Orders', 'axis' => 'right', 'color' => 'var(--demo-chart-secondary)'],
            ]"
            :margin="['left' => 36, 'right' => 45, 'bottom' => 30]"
            :left-axis="['domain' => [0, 12000], 'ticks' => [0, 3000, 6000, 9000, 12000], 'prefix' => '$', 'suffix' => 'k', 'divisor' => 1000]"
            :right-axis="['domain' => [0, 1000], 'ticks' => [0, 250, 500, 750, 1000], 'compact' => false]"
            aria-label="Revenue and Orders" />
    </x-jds::card.content>
</x-jds::card>
