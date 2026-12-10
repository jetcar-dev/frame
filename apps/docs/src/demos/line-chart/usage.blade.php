@php
    $data = [
        ['label' => 'Jan', 'organic' => 2000, 'paid' => 1000],
        ['label' => 'Feb', 'organic' => 15000, 'paid' => 10000],
        ['label' => 'Mar', 'organic' => 8000, 'paid' => 12000],
        ['label' => 'Apr', 'organic' => 14000, 'paid' => 14000],
        ['label' => 'May', 'organic' => 15000, 'paid' => 8000],
        ['label' => 'Jun', 'organic' => 8000, 'paid' => 9000],
        ['label' => 'Jul', 'organic' => 18000, 'paid' => 12000],
        ['label' => 'Aug', 'organic' => 18000, 'paid' => 10000],
        ['label' => 'Sep', 'organic' => 20000, 'paid' => 5000],
        ['label' => 'Oct', 'organic' => 17000, 'paid' => 12000],
        ['label' => 'Nov', 'organic' => 22000, 'paid' => 18000],
        ['label' => 'Dec', 'organic' => 15000, 'paid' => 9000],
    ];
@endphp

<x-jds::card style="inline-size:min(100%, 520px); border-radius:calc(var(--jds-radius) * 2); --demo-chart-secondary:oklch(from var(--jds-accent) calc(l - .24) c h)">
    <x-jds::card.header style="flex-direction:row;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:4px 12px">
        <x-jds::card.title style="font-size:1rem">Traffic Source</x-jds::card.title>
        <x-jds::widget.legend role="group" aria-label="Series">
            <x-jds::widget.legend-item color="var(--jds-accent)">Organic</x-jds::widget.legend-item>
            <x-jds::widget.legend-item color="var(--demo-chart-secondary)">Paid Ads</x-jds::widget.legend-item>
        </x-jds::widget.legend>
    </x-jds::card.header>
    <x-jds::card.content style="gap:16px">
        <div>
            <x-jds::number-value :value="231856" style="font-size:1.125rem;font-weight:600;line-height:1.5rem" />
            <x-jds::card.description style="font-size:.75rem">Sessions</x-jds::card.description>
        </div>
        <x-jds::line-chart :data="$data" :height="180"
            :series="[
                ['dataKey' => 'organic', 'label' => 'Organic', 'curve' => 'linear', 'color' => 'var(--jds-accent)'],
                ['dataKey' => 'paid', 'label' => 'Paid Ads', 'curve' => 'linear', 'color' => 'var(--demo-chart-secondary)'],
            ]"
            :margin="['left' => 40, 'right' => 10, 'bottom' => 30]"
            :left-axis="['domain' => [0, 22000], 'ticks' => [0, 5000, 10000, 20000]]"
            aria-label="Traffic Source" />
    </x-jds::card.content>
</x-jds::card>
