@php
    $metrics = [
        ['첫 응답 시간', 16, '27%', [25, 22, 27, 20, 24, null, 20, 21, 18, 15, 16], [0, 29], 'var(--jds-success)', false],
        ['해결까지 걸린 시간', 141, '20%', [190, 178, 195, 166, 177, null, 157, 163, 152, 154, 141], [0, 205], 'var(--jds-accent)', true],
    ];
@endphp

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, max(15.625rem, calc((100% - 12px) / 2))), 1fr)); gap: 12px; width: min(100%, 900px); padding: 24px;">
    @foreach ($metrics as [$title, $minutes, $change, $data, $domain, $color, $bridge])
        <x-jds::kpi>
            <x-jds::kpi.header><x-jds::kpi.title>{{ $title }}</x-jds::kpi.title></x-jds::kpi.header>
            <x-jds::kpi.content style="align-items: end; grid-template-columns: minmax(min(8rem, 58%), 1fr) minmax(0, 1fr);">
                <div style="display: grid; gap: 4px; justify-items: start;">
                    <x-jds::kpi.value :value="$minutes" format="unit" unit="minute" style="font-size: 1.875rem; line-height: 2.25rem;" />
                    <x-jds::kpi.trend trend="down" variant="tertiary">{{ $change }}<x-slot:suffix>전주 대비</x-slot:suffix></x-jds::kpi.trend>
                </div>
                <x-jds::kpi.chart :data="$data" placement="inline" :height="70" :domain="$domain" :color="$color" :connect-nulls="$bridge" :label="$title.' 추이'" />
            </x-jds::kpi.content>
        </x-jds::kpi>
    @endforeach
</div>
