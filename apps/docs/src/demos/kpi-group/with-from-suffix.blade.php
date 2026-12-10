@php
    $metrics = [
        ['총구독자', 71897, 'decimal', 0, 'up', '12%', '70,946'],
        ['평균 열람률', 0.5816, 'percent', 2, 'up', '2.02%', '56.14%'],
        ['평균 클릭률', 0.2457, 'percent', 2, 'down', '4.05%', '28.62%'],
    ];
@endphp

<x-jds::kpi-group :is-responsive="true" style="width: min(100%, 900px);" role="group" aria-label="주요 지표">
    @foreach ($metrics as [$title, $value, $format, $digits, $direction, $change, $past])
        @unless ($loop->first)
            <x-jds::kpi-group.separator />
        @endunless
        <x-jds::kpi>
            <x-jds::kpi.header><x-jds::kpi.title>{{ $title }}</x-jds::kpi.title></x-jds::kpi.header>
            <x-jds::kpi.content>
                <div style="display: flex; flex-wrap: wrap; align-items: baseline; gap: 6px; min-width: 0;">
                    <x-jds::kpi.value :value="$value" :format="$format" :currency="$format === 'currency' ? 'USD' : null" :maximum-fraction-digits="$digits" />
                    <span style="font-size: .75rem; color: var(--jds-muted);">이전 {{ $past }}</span>
                </div>
                <x-jds::kpi.trend :trend="$direction">{{ $change }}</x-jds::kpi.trend>
            </x-jds::kpi.content>
        </x-jds::kpi>
    @endforeach
</x-jds::kpi-group>
