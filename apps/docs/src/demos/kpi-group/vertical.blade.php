@php
    $metrics = [
        ['매출', 228451, 'currency', 0, 'up', '+3.3%'],
        ['비용', 25108, 'currency', 0, 'down', '-3.3%'],
        ['이익', 203133, 'currency', 0, 'up', '+4.1%'],
    ];
@endphp

<x-jds::kpi-group orientation="vertical" style="width: min(100%, 216px);" role="group" aria-label="주요 지표">
    @foreach ($metrics as [$title, $value, $format, $digits, $direction, $change])
        @unless ($loop->first)
            <x-jds::kpi-group.separator />
        @endunless
        <x-jds::kpi>
            <x-jds::kpi.header><x-jds::kpi.title>{{ $title }}</x-jds::kpi.title></x-jds::kpi.header>
            <x-jds::kpi.content>
                <x-jds::kpi.value :value="$value" :format="$format" :currency="$format === 'currency' ? 'USD' : null" :maximum-fraction-digits="$digits" />
                <x-jds::kpi.trend :trend="$direction">{{ $change }}</x-jds::kpi.trend>
            </x-jds::kpi.content>
        </x-jds::kpi>
    @endforeach
</x-jds::kpi-group>
