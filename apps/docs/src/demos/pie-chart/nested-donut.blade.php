@php
    $quarters = ['Q1', 'Q2', 'Q3', 'Q4'];
    $colors = ['var(--jds-chart-4)', 'var(--jds-chart-3)', 'var(--jds-chart-2)', 'var(--jds-chart-1)'];
    $lastYear = [24, 25, 23, 28];
    $thisYear = [28, 31, 30, 36];
    $rings = [
        [
            'data' => array_map(fn ($index) => ['name' => $quarters[$index].' · Last year', 'value' => $lastYear[$index], 'color' => $colors[$index]], array_keys($quarters)),
            'innerRadius' => 39.1,
            'outerRadius' => 52.9,
        ],
        [
            'data' => array_map(fn ($index) => ['name' => $quarters[$index].' · This year', 'value' => $thisYear[$index], 'color' => $colors[$index]], array_keys($quarters)),
            'innerRadius' => 64.4,
            'outerRadius' => 78.2,
        ],
    ];
@endphp

<x-jds::card style="inline-size:min(100%, 400px); border-radius:calc(var(--jds-radius) * 2)">
    <x-jds::card.header>
        <x-jds::card.title style="font-size:1rem">Revenue: This Year vs Last</x-jds::card.title>
    </x-jds::card.header>
    <x-jds::card.content style="gap:var(--jds-spacing)">
        <x-jds::pie-chart :$rings :height="240" :width="368" :padding-angle="2" rounded aria-label="작년과 올해 매출">
            <x-jds::widget.legend style="justify-content:center">
                @foreach ($quarters as $index => $quarter)
                    <x-jds::widget.legend-item :color="$colors[$index]">{{ $quarter }}</x-jds::widget.legend-item>
                @endforeach
            </x-jds::widget.legend>
            <p style="display:flex;justify-content:center;gap:16px;margin:8px 0 0;font-size:.75rem;color:var(--jds-muted)">
                <span>Last year (inner)</span><span>This year (outer)</span>
            </p>
        </x-jds::pie-chart>
    </x-jds::card.content>
</x-jds::card>
