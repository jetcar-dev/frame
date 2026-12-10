@php
    $metrics = [
        ['총클릭', 2441, 'decimal', 'up', '3.5%', '30일 기준', 'var(--jds-accent)', [21, 25, 19, 31, 27, 33, 37, 36, 41, 46, 44, 50]],
        ['이탈률', 0.423, 'percent', 'down', '5.9%', '7일 대비', 'var(--jds-danger)', [50, 46, 47, 41, 44, 39, 37, 36, 33, 31, 32, 29]],
    ];
@endphp

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, max(15.625rem, calc((100% - 12px) / 2))), 1fr)); gap: 12px; width: min(100%, 900px); padding: 24px;">
    @foreach ($metrics as [$title, $value, $format, $trend, $change, $period, $color, $data])
        <x-jds::kpi>
            <x-jds::kpi.header><x-jds::kpi.title>{{ $title }}</x-jds::kpi.title></x-jds::kpi.header>
            <x-jds::kpi.content style="align-items: end; grid-template-columns: minmax(min(8rem, 58%), 1fr) minmax(0, 1fr);">
                <div style="display: grid; gap: 4px; justify-items: start;">
                    <x-jds::kpi.value :value="$value" :format="$format" :maximum-fraction-digits="1" style="font-size: 1.875rem; line-height: 2.25rem;" />
                    <x-jds::kpi.trend :trend="$trend" variant="tertiary">{{ $change }}<x-slot:suffix>{{ $period }}</x-slot:suffix></x-jds::kpi.trend>
                </div>
                <x-jds::kpi.chart :data="$data" placement="inline" :height="70" :domain="[0, 62]" :color="$color" :label="$title.' 추이'" />
            </x-jds::kpi.content>
        </x-jds::kpi>
    @endforeach
</div>
